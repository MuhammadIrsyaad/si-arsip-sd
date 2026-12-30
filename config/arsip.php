<?php

return [
    'jenis_surat' => [
        'Surat Dinas',
        'Surat Edaran',
        'Surat Undangan',
        'Surat Keputusan',
        'Surat Tugas',
        'Surat Keterangan',
        'Surat Pemberitahuan',
        'Lainnya',
    ],

    'sifat_surat' => [
        'Biasa',
        'Penting',
        'Rahasia',
    ],

    'status_surat_masuk' => [
        'Diterima',
        'Diproses',
        'Selesai',
    ],

    'storage_disk' => 'local',

    'max_file_size_kb' => 5120, // 5 MB

    'allowed_mimes' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
];
