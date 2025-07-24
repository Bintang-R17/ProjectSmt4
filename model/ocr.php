<?php
class OCR {
    public function scanKtp($imagePath) {
        $apiKey = 'K81980346288957';

        // Copy ke file temp dengan .png
        $extFile = tempnam(sys_get_temp_dir(), 'ocr_') . '.png';
        copy($imagePath, $extFile);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.ocr.space/parse/image',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => 15, // ✅ Set timeout di sini
            CURLOPT_POSTFIELDS => [
                'apikey' => $apiKey,
                'language' => 'eng', // ✅ Gunakan "ind" agar OCR lebih cocok untuk KTP
                'isOverlayRequired' => 'false',
                'OCREngine' => 1,
                'file' => new CURLFile($extFile),
            ],
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            die("CURL ERROR: " . curl_error($curl));
        }


        curl_close($curl);
        unlink($extFile);

        // echo "<h3>DEBUG RESPONSE MENTAH</h3><pre>" . htmlspecialchars($response) . "</pre>";
        $result = json_decode($response, true);
        $text = $result['ParsedResults'][0]['ParsedText'] ?? '';

        return $this->parseText($text);
    }

    private function parseText($text) {
    $lines = explode("\n", $text);
    $data = [
        'text_raw' => $text,
        'nik' => '',
        'nama' => '',
        'tanggal_lahir' => '',
        'jenis_kelamin' => '',
        'alamat' => '',
        'agama' => '',
        'status_perkawinan' => ''
    ];

    $foundNik = false;
    $collectingAlamat = false;
    $alamatLines = [];

    foreach ($lines as $i => $line) {
        $line = trim($line);

        // Cari NIK
        if (!$foundNik && preg_match('/\b\d{16}\b/', $line)) {
            $data['nik'] = $line;
            $foundNik = true;
            continue;
        }

        // Ambil nama setelah nik
        if ($foundNik && empty($data['nama']) && !empty($line)) {
            $data['nama'] = ucwords(strtolower($line));
            continue;
        }

        // TTL
        if (empty($data['tanggal_lahir']) && preg_match('/\d{2}[-\/.]\d{2}[-\/.]\d{4}/', $line, $matches)) {
            $data['tanggal_lahir'] = date('Y-m-d', strtotime($matches[0]));
        }

        // Jenis Kelamin
        if (empty($data['jenis_kelamin']) && stripos($line, 'LAKI') !== false) {
            $data['jenis_kelamin'] = 'Laki-Laki';
        } elseif (empty($data['jenis_kelamin']) && stripos($line, 'PEREMPUAN') !== false) {
            $data['jenis_kelamin'] = 'Perempuan';
        }

        // Deteksi mulai alamat (setelah "Alamat" atau jika ada "JL" atau "RT")
        if (!$collectingAlamat && preg_match('/(ALAMAT|JL\.?|RT|RW|DESA|KELURAHAN|KECAMATAN)/i', $line)) {
            $collectingAlamat = true;
        }

        // Jika sedang mengumpulkan alamat
        if ($collectingAlamat) {
            // Berhenti jika ketemu penanda data non-alamat
            if (preg_match('/(AGAMA|KAWIN|CERAI|ISLAM|PEKERJAAN|WNI|HINDU|KRISTEN|KATOLIK)/i', $line)) {
                $collectingAlamat = false;
            }
            $alamatLines[] = $line;
        }

        // Agama
        if (empty($data['agama']) && preg_match('/(ISLAM|KRISTEN|KATOLIK|HINDU|BUDDHA|KONGHUCU)/i', $line, $match)) {
            $data['agama'] = ucfirst(strtolower($match[0]));
        }

        // Status
        if (empty($data['status_perkawinan']) && preg_match('/(KAWIN|BELUM KAWIN|CERAI)/i', $line, $match)) {
            $data['status_perkawinan'] = ucfirst(strtolower($match[0]));
        }
    }

    // Gabungkan alamat jika ada
    if (!empty($alamatLines)) {
        $data['alamat'] = implode(', ', array_map('trim', $alamatLines));
    }

    return $data;
}


}
