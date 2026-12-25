<?php

namespace App\Services;

use ZipArchive;
use Carbon\Carbon;

class SpreadsheetExportService
{
    /**
     * Escape XML string
     */
    protected static function escapeXml($str): string
    {
        return htmlspecialchars((string)$str, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    /**
     * Convert 1-based column number to Excel letter (e.g., 1 -> A, 27 -> AA)
     */
    protected static function colToLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex > 0) {
            $rem = ($colIndex - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $colIndex = intval(($colIndex - $rem) / 26);
        }
        return $letter;
    }

    /**
     * Export lab usage recap to XLSX (OpenXML)
     */
    public function exportLabUsageXlsx(
        array $jadwals,
        array $peminjamans,
        int $bulan,
        int $tahun,
        string $namaBulan,
        string $lokasiFilter,
        array $stats,
        string $adminName
    ): string {
        $tempFile = tempnam(sys_get_temp_dir(), 'silab_rekap_') . '.xlsx';
        $zip = new ZipArchive();

        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat berkas arsip XLSX.');
        }

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="Rekap Pemakaian Lab" sheetId="1" r:id="rId1"/>
    <sheet name="Peminjaman Alat Lab" sheetId="2" r:id="rId2"/>
  </sheets>
</workbook>';
        $zip->addFromString('xl/workbook.xml', $wb);

        // 5. xl/styles.xml
        // Style definitions:
        // 0: default
        // 1: Big Title (Bold 14pt, Blue #0B86C8)
        // 2: Subtitle (11pt, Italic/Dark Gray)
        // 3: Table Header (Bold 11pt, White, Solid Fill #0B86C8, Center, Thin Border)
        // 4: Table Data Center (Border, Center)
        // 5: Table Data Left (Border, Left)
        // 6: Table Data Right (Border, Right)
        // 7: Summary Total Row (Bold, Light Gray Fill #E9ECEF, Center, Border)
        // 8: Summary Total Row Right (Bold, Light Gray Fill #E9ECEF, Right, Border)
        // 9: Card Label (Bold 10pt, Gray Fill)
        // 10: Card Value (Bold 12pt, Center, Border)
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="6">
    <font><name val="Calibri"/><sz val="11"/></font>
    <font><b/><name val="Calibri"/><sz val="14"/><color rgb="FF0B86C8"/></font>
    <font><b/><name val="Calibri"/><sz val="11"/><color rgb="FFFFFFFF"/></font>
    <font><b/><name val="Calibri"/><sz val="11"/></font>
    <font><i/><name val="Calibri"/><sz val="10"/><color rgb="FF555555"/></font>
    <font><b/><name val="Calibri"/><sz val="12"/><color rgb="FF0B86C8"/></font>
  </fonts>
  <fills count="5">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF0B86C8"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFE9ECEF"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFF8F9FA"/></patternFill></fill>
  </fills>
  <borders count="3">
    <border><left/><right/><top/><bottom/></border>
    <border>
      <left style="thin"><color rgb="FFB0BEC5"/></left>
      <right style="thin"><color rgb="FFB0BEC5"/></right>
      <top style="thin"><color rgb="FFB0BEC5"/></top>
      <bottom style="thin"><color rgb="FFB0BEC5"/></bottom>
    </border>
    <border>
      <left style="thin"><color rgb="FFB0BEC5"/></left>
      <right style="thin"><color rgb="FFB0BEC5"/></right>
      <top style="thin"><color rgb="FFB0BEC5"/></top>
      <bottom style="double"><color rgb="FF333333"/></bottom>
    </border>
  </borders>
  <cellXfs count="11">
    <xf fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>
    <xf fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1"/>
    <xf fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
    <xf fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf fontId="3" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf fontId="3" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
  </cellXfs>
</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. Sheet 1: Rekap Jadwal Pemakaian Lab
        $sheet1 = $this->buildSheet1Xml($jadwals, $namaBulan, $tahun, $lokasiFilter, $stats, $adminName);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1);

        // 7. Sheet 2: Rekap Peminjaman Alat
        $sheet2 = $this->buildSheet2Xml($peminjamans, $namaBulan, $tahun, $adminName);
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2);

        $zip->close();
        return $tempFile;
    }

    /**
     * Build XML content for Sheet 1 (Rekap Jadwal Praktikum)
     */
    protected function buildSheet1Xml(
        array $jadwals,
        string $namaBulan,
        int $tahun,
        string $lokasiFilter,
        array $stats,
        string $adminName
    ): string {
        $cols = '  <cols>
    <col min="1" max="1" width="6" customWidth="1"/>
    <col min="2" max="2" width="16" customWidth="1"/>
    <col min="3" max="3" width="18" customWidth="1"/>
    <col min="4" max="4" width="14" customWidth="1"/>
    <col min="5" max="5" width="24" customWidth="1"/>
    <col min="6" max="6" width="26" customWidth="1"/>
    <col min="7" max="7" width="14" customWidth="1"/>
    <col min="8" max="8" width="26" customWidth="1"/>
    <col min="9" max="9" width="38" customWidth="1"/>
    <col min="10" max="10" width="14" customWidth="1"/>
    <col min="11" max="11" width="30" customWidth="1"/>
  </cols>';

        $rows = [];
        $r = 1;

        // Title Block
        $rows[] = "<row r=\"{$r}\" ht=\"26\" customHeight=\"1\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"1\"><is><t>SISTEM INFORMASI LABORATORIUM (SILAB)</t></is></c></row>";
        $r++;
        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"1\"><is><t>REKAPITULASI PEMAKAIAN LABORATORIUM</t></is></c></row>";
        $r++;
        $periodeText = "Periode: {$namaBulan} {$tahun}" . ($lokasiFilter !== 'Semua' ? " | Lokasi: {$lokasiFilter}" : ' | Semua Laboratorium');
        $rows[] = "<row r=\"{$r}\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"2\"><is><t>" . self::escapeXml($periodeText) . "</t></is></c></row>";
        $r++;
        $metaText = "Dicetak oleh: " . self::escapeXml($adminName) . " pada " . Carbon::now()->translatedFormat('d F Y, H:i') . " WIB";
        $rows[] = "<row r=\"{$r}\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"2\"><is><t>{$metaText}</t></is></c></row>";
        $r += 2; // Blank row

        // Metric Summary Block
        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\">
          <c r=\"A{$r}\" t=\"inlineStr\" s=\"9\"><is><t>Ringkasan:</t></is></c>
          <c r=\"B{$r}\" t=\"inlineStr\" s=\"9\"><is><t>Total Sesi Praktikum</t></is></c>
          <c r=\"C{$r}\" s=\"10\"><v>{$stats['total_sesi']}</v></c>
          <c r=\"E{$r}\" t=\"inlineStr\" s=\"9\"><is><t>Total Durasi Jam</t></is></c>
          <c r=\"F{$r}\" s=\"10\"><v>{$stats['total_jam']}</v></c>
          <c r=\"H{$r}\" t=\"inlineStr\" s=\"9\"><is><t>Total Siswa Hadir</t></is></c>
          <c r=\"I{$r}\" s=\"10\"><v>{$stats['total_kehadiran']}</v></c>
        </row>";
        $r += 2; // Blank row

        // Table Header
        $rows[] = "<row r=\"{$r}\" ht=\"30\" customHeight=\"1\">
          <c r=\"A{$r}\" t=\"inlineStr\" s=\"3\"><is><t>No</t></is></c>
          <c r=\"B{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Hari, Tanggal</t></is></c>
          <c r=\"C{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Jam Praktikum</t></is></c>
          <c r=\"D{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Durasi (Menit)</t></is></c>
          <c r=\"E{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Laboratorium / Lokasi</t></is></c>
          <c r=\"F{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Mata Pelajaran</t></is></c>
          <c r=\"G{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Kelas</t></is></c>
          <c r=\"H{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Guru Pengampu</t></is></c>
          <c r=\"I{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Topik / Judul Praktikum</t></is></c>
          <c r=\"J{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Siswa Hadir</t></is></c>
          <c r=\"K{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Keterangan</t></is></c>
        </row>";
        $r++;

        $totalDurasi = 0;
        $totalHadir = 0;
        $no = 1;

        if (empty($jadwals)) {
            $rows[] = "<row r=\"{$r}\">
              <c r=\"A{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"B{$r}\" t=\"inlineStr\" s=\"5\"><is><t>Tidak ada jadwal praktikum pada periode ini.</t></is></c>
              <c r=\"C{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"D{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"E{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
              <c r=\"F{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
              <c r=\"G{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"H{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
              <c r=\"I{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
              <c r=\"J{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"K{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
            </row>";
            $r++;
        } else {
            foreach ($jadwals as $item) {
                $durasi = (int)($item['durasi_menit'] ?? 0);
                $hadir = $item['siswa_hadir'];
                $totalDurasi += $durasi;
                $totalHadir += $hadir ?? 0;

                $tglFormatted = self::escapeXml($item['tanggal_formatted'] ?? '');
                $jamFormatted = self::escapeXml($item['jam_formatted'] ?? '');
                $lokasi = self::escapeXml($item['lokasi'] ?? '-');
                $mapel = self::escapeXml($item['mapel'] ?? '-');
                $kelas = self::escapeXml($item['kelas'] ?? '-');
                $guru = self::escapeXml($item['guru'] ?? '-');
                $judul = self::escapeXml($item['judul'] ?? '-');
                $ket = self::escapeXml($item['deskripsi'] ?? '-');
                $selHadir = $hadir === null
                    ? "<c r=\"J{$r}\" t=\"inlineStr\" s=\"4\"><is><t>Belum diisi</t></is></c>"
                    : "<c r=\"J{$r}\" s=\"4\"><v>{$hadir}</v></c>";

                $rows[] = "<row r=\"{$r}\">
                  <c r=\"A{$r}\" s=\"4\"><v>{$no}</v></c>
                  <c r=\"B{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$tglFormatted}</t></is></c>
                  <c r=\"C{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$jamFormatted}</t></is></c>
                  <c r=\"D{$r}\" s=\"4\"><v>{$durasi}</v></c>
                  <c r=\"E{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$lokasi}</t></is></c>
                  <c r=\"F{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$mapel}</t></is></c>
                  <c r=\"G{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$kelas}</t></is></c>
                  <c r=\"H{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$guru}</t></is></c>
                  <c r=\"I{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$judul}</t></is></c>
                  {$selHadir}
                  <c r=\"K{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$ket}</t></is></c>
                </row>";
                $no++;
                $r++;
            }
        }

        // Summary Row
        $rows[] = "<row r=\"{$r}\" ht=\"24\" customHeight=\"1\">
          <c r=\"A{$r}\" t=\"inlineStr\" s=\"7\"><is><t>TOTAL</t></is></c>
          <c r=\"B{$r}\" t=\"inlineStr\" s=\"7\"><is><t>" . count($jadwals) . " Sesi</t></is></c>
          <c r=\"C{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"D{$r}\" s=\"7\"><v>{$totalDurasi}</v></c>
          <c r=\"E{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"F{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"G{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"H{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"I{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"J{$r}\" s=\"7\"><v>{$totalHadir}</v></c>
          <c r=\"K{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
        </row>";
        $r += 3; // Space before signature

        // Signatures Block
        $dateNow = Carbon::now()->translatedFormat('d F Y');
        $rows[] = "<row r=\"{$r}\"><c r=\"B{$r}\" t=\"inlineStr\"><is><t>Mengetahui,</t></is></c><c r=\"I{$r}\" t=\"inlineStr\"><is><t>Dicetak pada: {$dateNow}</t></is></c></row>";
        $r++;
        $rows[] = "<row r=\"{$r}\"><c r=\"B{$r}\" t=\"inlineStr\"><is><t>Kepala Laboratorium</t></is></c><c r=\"I{$r}\" t=\"inlineStr\"><is><t>Petugas Laboran / Admin</t></is></c></row>";
        $r += 4;
        $rows[] = "<row r=\"{$r}\"><c r=\"B{$r}\" t=\"inlineStr\" s=\"3\"><is><t>( .................................... )</t></is></c><c r=\"I{$r}\" t=\"inlineStr\" s=\"3\"><is><t>(" . self::escapeXml($adminName) . ")</t></is></c></row>";

        $sheetData = implode("\n", $rows);

        return "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>
<worksheet xmlns=\"http://schemas.openxmlformats.org/spreadsheetml/2006/main\">
{$cols}
  <sheetData>
{$sheetData}
  </sheetData>
</worksheet>";
    }

    /**
     * Build XML content for Sheet 2 (Rekap Peminjaman Alat)
     */
    protected function buildSheet2Xml(
        array $peminjamans,
        string $namaBulan,
        int $tahun,
        string $adminName
    ): string {
        $cols = '  <cols>
    <col min="1" max="1" width="6" customWidth="1"/>
    <col min="2" max="2" width="18" customWidth="1"/>
    <col min="3" max="3" width="28" customWidth="1"/>
    <col min="4" max="4" width="14" customWidth="1"/>
    <col min="5" max="5" width="26" customWidth="1"/>
    <col min="6" max="6" width="10" customWidth="1"/>
    <col min="7" max="7" width="15" customWidth="1"/>
    <col min="8" max="8" width="16" customWidth="1"/>
    <col min="9" max="9" width="16" customWidth="1"/>
    <col min="10" max="10" width="16" customWidth="1"/>
    <col min="11" max="11" width="30" customWidth="1"/>
  </cols>';

        $rows = [];
        $r = 1;

        // Title Block
        $rows[] = "<row r=\"{$r}\" ht=\"26\" customHeight=\"1\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"1\"><is><t>SISTEM INFORMASI LABORATORIUM (SILAB)</t></is></c></row>";
        $r++;
        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"1\"><is><t>REKAPITULASI PEMINJAMAN ALAT LABORATORIUM</t></is></c></row>";
        $r++;
        $rows[] = "<row r=\"{$r}\"><c r=\"A{$r}\" t=\"inlineStr\" s=\"2\"><is><t>Periode: {$namaBulan} {$tahun}</t></is></c></row>";
        $r += 2;

        // Table Header
        $rows[] = "<row r=\"{$r}\" ht=\"30\" customHeight=\"1\">
          <c r=\"A{$r}\" t=\"inlineStr\" s=\"3\"><is><t>No</t></is></c>
          <c r=\"B{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Kode Pinjam</t></is></c>
          <c r=\"C{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Nama Alat</t></is></c>
          <c r=\"D{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Tipe</t></is></c>
          <c r=\"E{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Nama Peminjam</t></is></c>
          <c r=\"F{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Jumlah</t></is></c>
          <c r=\"G{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Tgl Pinjam</t></is></c>
          <c r=\"H{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Rencana Kembali</t></is></c>
          <c r=\"I{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Aktual Kembali</t></is></c>
          <c r=\"J{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Status</t></is></c>
          <c r=\"K{$r}\" t=\"inlineStr\" s=\"3\"><is><t>Keperluan</t></is></c>
        </row>";
        $r++;

        $totalBarang = 0;
        $no = 1;

        if (empty($peminjamans)) {
            $rows[] = "<row r=\"{$r}\">
              <c r=\"A{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"B{$r}\" t=\"inlineStr\" s=\"5\"><is><t>Tidak ada data peminjaman alat pada periode ini.</t></is></c>
              <c r=\"C{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
              <c r=\"D{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"E{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
              <c r=\"F{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"G{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"H{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"I{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"J{$r}\" t=\"inlineStr\" s=\"4\"><is><t>-</t></is></c>
              <c r=\"K{$r}\" t=\"inlineStr\" s=\"5\"><is><t>-</t></is></c>
            </row>";
            $r++;
        } else {
            foreach ($peminjamans as $pinjam) {
                $jml = (int)($pinjam['jumlah_pinjam'] ?? 1);
                $totalBarang += $jml;

                $kode = self::escapeXml($pinjam['kode_peminjaman'] ?? '-');
                $alat = self::escapeXml($pinjam['nama_alat'] ?? '-');
                $tipe = self::escapeXml(ucfirst($pinjam['peminjam_type'] ?? '-'));
                $peminjamNama = self::escapeXml($pinjam['nama_peminjam'] ?? '-');
                $tglPinjam = self::escapeXml($pinjam['tgl_pinjam'] ?? '-');
                $tglKembaliRencana = self::escapeXml($pinjam['tgl_kembali_rencana'] ?? '-');
                $tglKembaliAktual = self::escapeXml($pinjam['tgl_kembali_aktual'] ?? '-');
                $status = self::escapeXml(ucfirst($pinjam['status'] ?? '-'));
                $keperluan = self::escapeXml($pinjam['keperluan'] ?? '-');

                $rows[] = "<row r=\"{$r}\">
                  <c r=\"A{$r}\" s=\"4\"><v>{$no}</v></c>
                  <c r=\"B{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$kode}</t></is></c>
                  <c r=\"C{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$alat}</t></is></c>
                  <c r=\"D{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$tipe}</t></is></c>
                  <c r=\"E{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$peminjamNama}</t></is></c>
                  <c r=\"F{$r}\" s=\"4\"><v>{$jml}</v></c>
                  <c r=\"G{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$tglPinjam}</t></is></c>
                  <c r=\"H{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$tglKembaliRencana}</t></is></c>
                  <c r=\"I{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$tglKembaliAktual}</t></is></c>
                  <c r=\"J{$r}\" t=\"inlineStr\" s=\"4\"><is><t>{$status}</t></is></c>
                  <c r=\"K{$r}\" t=\"inlineStr\" s=\"5\"><is><t>{$keperluan}</t></is></c>
                </row>";
                $no++;
                $r++;
            }
        }

        // Summary Row
        $rows[] = "<row r=\"{$r}\" ht=\"24\" customHeight=\"1\">
          <c r=\"A{$r}\" t=\"inlineStr\" s=\"7\"><is><t>TOTAL</t></is></c>
          <c r=\"B{$r}\" t=\"inlineStr\" s=\"7\"><is><t>" . count($peminjamans) . " Transaksi</t></is></c>
          <c r=\"C{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"D{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"E{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"F{$r}\" s=\"7\"><v>{$totalBarang}</v></c>
          <c r=\"G{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"H{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"I{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"J{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
          <c r=\"K{$r}\" t=\"inlineStr\" s=\"7\"><is><t>-</t></is></c>
        </row>";

        $sheetData = implode("\n", $rows);

        return "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>
<worksheet xmlns=\"http://schemas.openxmlformats.org/spreadsheetml/2006/main\">
{$cols}
  <sheetData>
{$sheetData}
  </sheetData>
</worksheet>";
    }

    /**
     * Generate CSV content with UTF-8 BOM
     */
    public function exportLabUsageCsv(
        array $jadwals,
        string $namaBulan,
        int $tahun,
        string $lokasiFilter,
        array $stats,
        string $adminName
    ): string {
        $output = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel compatibility

        // Header info
        $output .= "SISTEM INFORMASI LABORATORIUM (SILAB)\n";
        $output .= "REKAPITULASI PEMAKAIAN LABORATORIUM\n";
        $output .= "Periode:,\"{$namaBulan} {$tahun}\"\n";
        $output .= "Lokasi:,\"" . ($lokasiFilter !== 'Semua' ? $lokasiFilter : 'Semua Laboratorium') . "\"\n";
        $output .= "Dicetak Oleh:,\"{$adminName}\",Tanggal:,\"" . date('Y-m-d H:i') . "\"\n";
        $output .= "Total Sesi:,\"{$stats['total_sesi']}\",Total Durasi (Jam):,\"{$stats['total_jam']}\",Total Kehadiran:,\"{$stats['total_kehadiran']}\"\n\n";

        // Columns
        $output .= "\"No\",\"Hari, Tanggal\",\"Waktu\",\"Durasi (Menit)\",\"Laboratorium / Lokasi\",\"Mata Pelajaran\",\"Kelas\",\"Guru Pengampu\",\"Topik / Judul Praktikum\",\"Siswa Hadir\",\"Keterangan\"\n";

        $no = 1;
        $totalDurasi = 0;
        $totalHadir = 0;

        foreach ($jadwals as $item) {
            $durasi = (int)($item['durasi_menit'] ?? 0);
            $hadir = $item['siswa_hadir'];
            $totalDurasi += $durasi;
            $totalHadir += $hadir ?? 0;

            $output .= sprintf(
                "\"%d\",\"%s\",\"%s\",\"%d\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\"\n",
                $no++,
                str_replace('"', '""', $item['tanggal_formatted'] ?? ''),
                str_replace('"', '""', $item['jam_formatted'] ?? ''),
                $durasi,
                str_replace('"', '""', $item['lokasi'] ?? '-'),
                str_replace('"', '""', $item['mapel'] ?? '-'),
                str_replace('"', '""', $item['kelas'] ?? '-'),
                str_replace('"', '""', $item['guru'] ?? '-'),
                str_replace('"', '""', $item['judul'] ?? '-'),
                $hadir ?? 'Belum diisi',
                str_replace('"', '""', $item['deskripsi'] ?? '-')
            );
        }

        // Summary row
        $output .= sprintf(
            "\"TOTAL\",\"%d Sesi\",\"-\",\"%d\",\"-\",\"-\",\"-\",\"-\",\"-\",\"%d\",\"-\"\n",
            count($jadwals),
            $totalDurasi,
            $totalHadir
        );

        return $output;
    }
}
