<?php

namespace App\Support\Susenas;

use RuntimeException;
use SimpleXMLElement;
use XMLReader;
use ZipArchive;

/**
 * Pembaca template LK Susenas (.xlsx) tingkat rendah: nilai sel, rumus, warna isi,
 * sel tertutup merge, dan validasi data (dropdown). Hanya dipakai saat membangun struktur.
 */
class XlsxBaca
{
    private ZipArchive $zip;

    /** @var list<string> */
    private array $sharedStrings = [];

    /** @var list<bool> per indeks style: true bila isi sel putih/tanpa warna */
    private array $stylePutih = [];

    /** @var array<string, string> nama sheet => path di dalam zip */
    private array $sheetPath = [];

    /** @var array<string, array> cache hasil baca per sheet */
    private array $cache = [];

    public function __construct(string $path)
    {
        $this->zip = new ZipArchive;
        if ($this->zip->open($path) !== true) {
            throw new RuntimeException("Tidak bisa membuka $path");
        }
        $this->bacaSharedStrings();
        $this->bacaStyles();
        $this->bacaWorkbook();
    }

    /** @return list<string> */
    public function namaSheet(): array
    {
        return array_keys($this->sheetPath);
    }

    /**
     * Sel-sel sebuah sheet sampai batas baris/kolom tertentu.
     *
     * @return array{sel: array<string, array{v: ?string, f: bool, putih: bool}>, tertutup: array<string, true>, validasi: list<array>}
     */
    public function sheet(string $nama, int $maksBaris = 400, int $maksKolom = 26): array
    {
        if (isset($this->cache[$nama])) {
            return $this->cache[$nama];
        }
        $path = $this->sheetPath[$nama] ?? throw new RuntimeException("Sheet $nama tidak ada");
        $xml = $this->zip->getFromName($path);

        $sel = [];
        $reader = new XMLReader;
        $reader->XML($xml, null, LIBXML_PARSEHUGE);
        while ($reader->read()) {
            if ($reader->nodeType !== XMLReader::ELEMENT || $reader->name !== 'c') {
                continue;
            }
            $ref = $reader->getAttribute('r');
            [$kol, $baris] = Sel::pisah($ref);
            if ($baris > $maksBaris) {
                break;
            }
            if (Sel::indeks($kol) > $maksKolom) {
                continue;
            }
            $c = new SimpleXMLElement($reader->readOuterXml());
            $v = isset($c->v) ? (string) $c->v : (isset($c->is) ? $this->teksInline($c->is) : null);
            if ((string) $c['t'] === 's' && $v !== null) {
                $v = $this->sharedStrings[(int) $v] ?? '';
            }
            $sel[$ref] = [
                'v' => $v,
                'f' => isset($c->f),
                'putih' => $this->stylePutih[(int) $c['s']] ?? true,
            ];
        }

        $this->cache[$nama] = [
            'sel' => $sel,
            'tertutup' => $this->selTertutupMerge($xml),
            'validasi' => $this->validasi($xml),
        ];

        return $this->cache[$nama];
    }

    /** Nilai pilihan sebuah validasi daftar, mis. "_56MKNN" atau "DROWDOWN!$H$1:$H$3". */
    public function opsiDaftar(string $rumus): array
    {
        $rumus = trim($rumus);
        if (str_starts_with($rumus, '"')) {
            return array_map('trim', explode(',', trim($rumus, '"')));
        }
        if (! str_contains($rumus, '!')) {
            $rumus = $this->namaTerdefinisi()[$rumus] ?? throw new RuntimeException("Nama $rumus tidak dikenal");
        }
        [$sheet, $rentang] = explode('!', $rumus, 2);
        $sheet = trim($sheet, "'");
        $data = $this->sheet($sheet)['sel'];
        $opsi = [];
        foreach (Sel::rentang(str_replace('$', '', $rentang)) as $ref) {
            $v = $data[$ref]['v'] ?? null;
            if ($v !== null && $v !== '') {
                $opsi[] = Sel::rapikanAngka($v);
            }
        }

        return $opsi;
    }

    /** @return array<string, string> */
    private function namaTerdefinisi(): array
    {
        static $hasil = null;
        if ($hasil !== null) {
            return $hasil;
        }
        $hasil = [];
        $wb = simplexml_load_string($this->zip->getFromName('xl/workbook.xml'));
        foreach ($wb->definedNames->definedName ?? [] as $dn) {
            $hasil[(string) $dn['name']] = (string) $dn;
        }

        return $hasil;
    }

    private function bacaSharedStrings(): void
    {
        $xml = $this->zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return;
        }
        $reader = new XMLReader;
        $reader->XML($xml, null, LIBXML_PARSEHUGE);
        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === 'si') {
                $this->sharedStrings[] = $this->teksInline(new SimpleXMLElement($reader->readOuterXml()));
            }
        }
    }

    private function teksInline(SimpleXMLElement $node): string
    {
        $teks = '';
        foreach ($node->xpath('.//*[local-name()="t"]') as $t) {
            $teks .= (string) $t;
        }

        return $teks;
    }

    private function bacaStyles(): void
    {
        $st = simplexml_load_string($this->zip->getFromName('xl/styles.xml'));
        $fillPutih = [];
        foreach ($st->fills->fill as $fill) {
            $p = $fill->patternFill;
            $jenis = (string) ($p['patternType'] ?? 'none');
            $fg = $p->fgColor;
            $fillPutih[] = $jenis === 'none' || $jenis === ''
                || ($fg && ((string) $fg['theme'] === '0' || strtoupper((string) $fg['rgb']) === 'FFFFFFFF'));
        }
        foreach ($st->cellXfs->xf as $xf) {
            $this->stylePutih[] = $fillPutih[(int) $xf['fillId']] ?? true;
        }
    }

    private function bacaWorkbook(): void
    {
        $rels = [];
        $relXml = simplexml_load_string($this->zip->getFromName('xl/_rels/workbook.xml.rels'));
        foreach ($relXml->Relationship as $r) {
            $rels[(string) $r['Id']] = (string) $r['Target'];
        }
        $wb = simplexml_load_string($this->zip->getFromName('xl/workbook.xml'));
        foreach ($wb->sheets->sheet as $sheet) {
            $rid = (string) $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            $target = ltrim($rels[$rid], '/');
            $this->sheetPath[(string) $sheet['name']] = str_starts_with($target, 'xl/') ? $target : 'xl/'.$target;
        }
    }

    /** @return array<string, true> sel yang tertutup merge (bukan sel kiri-atas) */
    private function selTertutupMerge(string $xml): array
    {
        $hasil = [];
        preg_match_all('/<mergeCell ref="([A-Z]+\d+):([A-Z]+\d+)"/', $xml, $m, PREG_SET_ORDER);
        foreach ($m as [, $awal, $akhir]) {
            foreach (Sel::rentang("$awal:$akhir") as $ref) {
                if ($ref !== $awal) {
                    $hasil[$ref] = true;
                }
            }
        }

        return $hasil;
    }

    /** @return list<array{refs: list<string>, tipe: string, f1: string, f2: string}> */
    private function validasi(string $xml): array
    {
        $hasil = [];
        preg_match_all('/<dataValidation\b([^>]*)>(.*?)<\/dataValidation>/s', $xml, $m, PREG_SET_ORDER);
        foreach ($m as [, $attr, $isi]) {
            preg_match('/sqref="([^"]+)"/', $attr, $sq);
            preg_match('/type="([^"]+)"/', $attr, $tp);
            preg_match('/<formula1>(.*?)<\/formula1>/s', $isi, $f1);
            preg_match('/<formula2>(.*?)<\/formula2>/s', $isi, $f2);
            $refs = [];
            foreach (preg_split('/\s+/', trim($sq[1] ?? '')) as $bagian) {
                if ($bagian === '') {
                    continue;
                }
                array_push($refs, ...(str_contains($bagian, ':') ? Sel::rentang($bagian) : [$bagian]));
            }
            $hasil[] = [
                'refs' => $refs,
                'tipe' => $tp[1] ?? '',
                'f1' => html_entity_decode($f1[1] ?? '', ENT_QUOTES | ENT_XML1),
                'f2' => html_entity_decode($f2[1] ?? '', ENT_QUOTES | ENT_XML1),
            ];
        }

        return $hasil;
    }
}
