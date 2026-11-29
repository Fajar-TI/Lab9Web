<?php
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// TUGASMU (bagian "Latihan function" di modul):

function konversiCelciusKeFahrenheit($c) {
    return $c * 9 / 5 + 32; 
}

function tentukanStatusNilai($nilai) {
    if ($nilai >= 85) {
        return 'A';
    } 
    elseif ($nilai >= 50) {
        return 'B';
    }
    elseif ($nilai >= 35) {
        return 'C';
    }
    elseif ($nilai >= 25) {
        return 'D';
    }
    elseif ($nilai >= 10) {
        return 'E';
    }
}

function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}
