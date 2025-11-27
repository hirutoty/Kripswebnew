<?php

return [
    'provinces' => [
        'Jawa Barat' => [
            'cities' => [
                'Bandung' => [
                    'subdistricts' => [
                        'Andir' => ['villages' => [
                            'Ciroyom' => ['shipping_costs' => [
                                'JNE' => ['price' => 10000, 'eta' => '2-3 hari'],
                                'J&T' => ['price' => 11000, 'eta' => '1-2 hari'],
                                'SiCepat' => ['price' => 10500, 'eta' => '2-4 hari'],
                                'Ninja' => ['price' => 9500, 'eta' => '3-5 hari'],
                                'Tiki' => ['price' => 10200, 'eta' => '2-3 hari'],
                            ]],
                            'Dunguscariang' => ['shipping_costs' => ['JNE' => 10500, 'J&T' => 11500, 'SiCepat' => 11000, 'Ninja' => 10000, 'Tiki' => 10700, 'eta' => '2-4 hari']],
                        ]],
                        'Astanaanyar' => ['villages' => [
                            'Nyengseret' => ['shipping_costs' => ['JNE' => ['price' => 11000, 'eta' => '2-3 hari']]],
                            'Panjunan' => ['shipping_costs' => ['JNE' => ['price' => 11500, 'eta' => '2-3 hari']]],
                        ]],
                    ]
                ],
                'Bekasi' => ['subdistricts' => ['Bantar Gebang' => ['villages' => ['Cikiwul' => ['shipping_costs' => ['JNE' => ['price' => 15000, 'eta' => '1-2 hari']]]]]]],
            ]
        ],
        'Jawa Tengah' => [
            'cities' => [
                'Semarang' => [
                    'subdistricts' => [
                        'Banyumanik' => ['villages' => [
                            'Banyumanik' => ['shipping_costs' => ['JNE' => ['price' => 20000, 'eta' => '3-4 hari']]],
                            'Gedawang' => ['shipping_costs' => ['JNE' => ['price' => 20500, 'eta' => '3-4 hari']]],
                        ]],
                    ]
                ],
                 'Surakarta' => ['subdistricts' => ['Banjarsari' => ['villages' => ['Banyuanyar' => ['shipping_costs' => ['JNE' => ['price' => 22000, 'eta' => '2-3 hari']]]]]]],
                'Banjarnegara' => ['subdistricts' => ['Banjarnegara' => ['villages' => ['Sokanandi' => ['shipping_costs' => ['JNE' => ['price' => 25000, 'eta' => '3-4 hari'], 'J&T' => ['price' => 26000, 'eta' => '2-3 hari']]]]]]],
                'Wonosobo' => ['subdistricts' => ['Wonosobo' => ['villages' => ['Jaraksari' => ['shipping_costs' => ['JNE' => ['price' => 27000, 'eta' => '3-4 hari'], 'J&T' => ['price' => 28000, 'eta' => '2-3 hari']]]]]]],
            ]
        ],
        'Jawa Timur' => [
            'cities' => [
                'Surabaya' => [
                    'subdistricts' => [
                        'Asemrowo' => ['villages' => [
                            'Asemrowo' => ['shipping_costs' => ['JNE' => ['price' => 30000, 'eta' => '1-2 hari']]],
                            'Genting' => ['shipping_costs' => ['JNE' => ['price' => 30500, 'eta' => '1-2 hari']]],
                        ]],
                    ]
                ],
                'Malang' => ['subdistricts' => ['Blimbing' => ['villages' => ['Arjosari' => ['shipping_costs' => ['JNE' => ['price' => 32000, 'eta' => '2-3 hari']]]]]]],
            ]
        ],
    ]
];
