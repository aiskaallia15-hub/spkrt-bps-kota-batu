<?php

namespace App\Support\Susenas;

use RuntimeException;
use ZipArchive;

/**
 * Mengisi sel-sel template .xlsx langsung di XML-nya, sehingga format, rumus, gambar,
 * komentar, dan validasi lain di workbook tetap utuh. Excel menghitung ulang semua rumus
 * saat file dibuka (fullCalcOnLoad).
 */
class XlsxTulis
{
    private ZipArchive $zip;

    /** @var array<string, string> nama sheet => path di zip */
    private array $sheetPath = [];

    /** @var array<string, string> XML sheet yang sedang diubah */
    private array $xml = [];

    public function __construct(private string $path)
    {
        $this->zip = new ZipArchive;
        if ($this->zip->open($path) !== true) {
            throw new RuntimeException("Tidak bisa membuka $path");
        }
        $rels = [];
        foreach (simplexml_load_string($this->zip->getFromName('xl/_rels/workbook.xml.rels'))->Relationship as $r) {
            $rels[(string) $r['Id']] = (string) $r['Target'];
        }
        foreach (simplexml_load_string($this->zip->getFromName('xl/workbook.xml'))->sheets->sheet as $s) {
            $rid = (string) $s->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            $target = ltrim($rels[$rid], '/');
            $this->sheetPath[(string) $s['name']] = str_starts_with($target, 'xl/') ? $target : 'xl/'.$target;
        }
    }

    /** Isi sel dengan angka, teks, atau kosongkan (null). Rumus di sel itu dihapus. */
    public function isi(string $sheet, string $ref, string|int|float|null $nilai): void
    {
        $this->ganti($sheet, $ref, function (string $attr) use ($ref, $nilai) {
            $attr = $this->tanpaAtribut($attr, 't');
            if ($nilai === null || $nilai === '') {
                return "<c r=\"$ref\"$attr/>";
            }
            if (is_int($nilai) || is_float($nilai) || (is_string($nilai) && is_numeric($nilai) && ! preg_match('/^0\d/', $nilai))) {
                return "<c r=\"$ref\"$attr><v>".$this->angka($nilai).'</v></c>';
            }

            return "<c r=\"$ref\"$attr t=\"inlineStr\"><is><t xml:space=\"preserve\">".$this->esc((string) $nilai).'</t></is></c>';
        });
    }

    /** Ganti isi sel dengan rumus (tanpa "=" di depan). */
    public function rumus(string $sheet, string $ref, string $rumus): void
    {
        $this->ganti($sheet, $ref, fn (string $attr) => "<c r=\"$ref\"".$this->tanpaAtribut($attr, 't').'><f>'.$this->esc($rumus).'</f></c>');
    }

    /** Hapus nilai tersimpan (cache) di semua sel berumus, agar tidak tersisa data contoh. */
    public function hapusCacheRumus(): void
    {
        foreach (array_keys($this->sheetPath) as $sheet) {
            $xml = $this->muat($sheet);
            $this->xml[$sheet] = preg_replace_callback(
                '/<c\b([^>]*)>(<f\b[^>]*(?:\/>|>.*?<\/f>))(?:<v>.*?<\/v>|<v\/>)?<\/c>/s',
                fn ($m) => '<c'.$this->tanpaAtribut($m[1], 't').'>'.$m[2].'</c>',
                $xml
            );
        }
    }

    /** Simpan perubahan; Excel diminta menghitung ulang semua rumus saat dibuka. */
    public function simpan(): void
    {
        foreach ($this->xml as $sheet => $xml) {
            $this->zip->addFromString($this->sheetPath[$sheet], $xml);
        }

        $wb = $this->zip->getFromName('xl/workbook.xml');
        if (preg_match('/<calcPr\b[^>]*\/?>/', $wb)) {
            $wb = preg_replace_callback('/<calcPr\b([^>]*?)(\/?)>/', function ($m) {
                $attr = preg_replace('/\s(fullCalcOnLoad|forceFullCalc)="[^"]*"/', '', $m[1]);

                return '<calcPr'.$attr.' fullCalcOnLoad="1"'.$m[2].'>';
            }, $wb, 1);
        } elseif (str_contains($wb, '</definedNames>')) {
            $wb = str_replace('</definedNames>', '</definedNames><calcPr fullCalcOnLoad="1"/>', $wb);
        } else {
            $wb = str_replace('</sheets>', '</sheets><calcPr fullCalcOnLoad="1"/>', $wb);
        }
        $this->zip->addFromString('xl/workbook.xml', $wb);

        // calcChain berisi urutan hitung lama; aman dihapus, Excel membuat ulang.
        if ($this->zip->locateName('xl/calcChain.xml') !== false) {
            $this->zip->deleteName('xl/calcChain.xml');
            foreach (['[Content_Types].xml', 'xl/_rels/workbook.xml.rels'] as $f) {
                $isi = preg_replace('/<(Override|Relationship)\b[^>]*calcChain[^>]*\/>/', '', $this->zip->getFromName($f));
                $this->zip->addFromString($f, $isi);
            }
        }

        $this->zip->close();
    }

    private function muat(string $sheet): string
    {
        if (! isset($this->xml[$sheet])) {
            $path = $this->sheetPath[$sheet] ?? throw new RuntimeException("Sheet $sheet tidak ada");
            $this->xml[$sheet] = $this->zip->getFromName($path);
        }

        return $this->xml[$sheet];
    }

    /** @param callable(string): string $buat menerima atribut lama (tanpa r), mengembalikan elemen <c> baru */
    private function ganti(string $sheet, string $ref, callable $buat): void
    {
        $xml = $this->muat($sheet);
        $pola = '/<c\b([^>]*?)\sr="'.$ref.'"([^>]*?)(?:\/>|>.*?<\/c>)/s';
        if (preg_match($pola, $xml, $m, PREG_OFFSET_CAPTURE)) {
            $attr = $m[1][0].$m[2][0];
            $baru = $buat(rtrim($attr) === '' ? '' : ' '.trim($attr));
            $this->xml[$sheet] = substr_replace($xml, $baru, $m[0][1], strlen($m[0][0]));

            return;
        }
        $this->xml[$sheet] = $this->sisipkanSel($xml, $ref, $buat(''));
    }

    /** Sel belum ada di XML: sisipkan ke baris yang benar, urut kolom. */
    private function sisipkanSel(string $xml, string $ref, string $elemen): string
    {
        [$kol, $baris] = Sel::pisah($ref);
        $idx = Sel::indeks($kol);

        if (preg_match('/<row\b[^>]*\sr="'.$baris.'"[^>]*?(\/>|>)/', $xml, $m, PREG_OFFSET_CAPTURE)) {
            $awal = $m[0][1];
            if ($m[1][0] === '/>') {
                $tag = substr($m[0][0], 0, -2).'>';

                return substr_replace($xml, $tag.$elemen.'</row>', $awal, strlen($m[0][0]));
            }
            $isiAwal = $awal + strlen($m[0][0]);
            $akhir = strpos($xml, '</row>', $isiAwal);
            $isi = substr($xml, $isiAwal, $akhir - $isiAwal);
            $posisi = strlen($isi);
            preg_match_all('/<c\b[^>]*\sr="([A-Z]+)\d+"/', $isi, $cs, PREG_OFFSET_CAPTURE);
            foreach ($cs[1] as $i => [$k]) {
                if (Sel::indeks($k) > $idx) {
                    $posisi = $cs[0][$i][1];
                    break;
                }
            }

            return substr_replace($xml, $elemen, $isiAwal + $posisi, 0);
        }

        // Baris belum ada: sisipkan sebelum baris berikutnya, atau di akhir sheetData.
        $barisBaru = "<row r=\"$baris\">$elemen</row>";
        preg_match_all('/<row\b[^>]*\sr="(\d+)"/', $xml, $rs, PREG_OFFSET_CAPTURE);
        foreach ($rs[1] as $i => [$r]) {
            if ((int) $r > $baris) {
                return substr_replace($xml, $barisBaru, $rs[0][$i][1], 0);
            }
        }
        if (str_contains($xml, '<sheetData/>')) {
            return str_replace('<sheetData/>', "<sheetData>$barisBaru</sheetData>", $xml);
        }

        return str_replace('</sheetData>', $barisBaru.'</sheetData>', $xml);
    }

    private function tanpaAtribut(string $attr, string $nama): string
    {
        return preg_replace('/\s'.$nama.'="[^"]*"/', '', $attr);
    }

    private function angka(string|int|float $n): string
    {
        if (is_string($n)) {
            return $n;
        }

        return is_int($n) ? (string) $n : rtrim(rtrim(sprintf('%.10F', $n), '0'), '.');
    }

    private function esc(string $s): string
    {
        // Buang karakter kontrol yang tidak sah di XML.
        $s = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $s);

        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
