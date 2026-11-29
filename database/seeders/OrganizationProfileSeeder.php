<?php

namespace Database\Seeders;

use App\Models\OrganizationProfile;
use Illuminate\Database\Seeder;

class OrganizationProfileSeeder extends Seeder
{
    /**
     * Seed the single organization profile record.
     */
    public function run(): void
    {
        $attributes = [
            'nama_organisasi' => 'Semar Rimba',
            'deskripsi_singkat' => 'Unit Kegiatan Mahasiswa Pecinta Alam SEMAR RIMBA hadir sebagai wahana pembentukan karakter mandiri dan kepemimpinan rimbawan muda.',
            'sejarah' => 'Unit Kegiatan Mahasiswa Pecinta Alam SEMAR RIMBA hadir sebagai wahana pembentukan karakter mandiri dan kepemimpinan rimbawan muda.',
            'visi' => 'Menjadikan SEMAR RIMBA sebagai wadah pembinaan mahasiswa Politeknik STIA LAN Bandung yang berkarakter tangguh, profesional dalam keahlian kealaman, serta terdepan dalam aksi kemanusiaan dan pelestarian lingkungan hidup.',
            'misi' => implode("\n", [
                'Kaderisasi & Pembinaan Karakter Mandiri: Menyelenggarakan pendidikan dan latihan bertahap yang membentuk kedisiplinan, integritas korsa, serta kepemimpinan lapangan bagi mahasiswa Politeknik STIA LAN Bandung.',
                'Penguasaan Kompetensi Teknis Lintas Matra: Mengembangkan keahlian operasional dan standar keselamatan (SOP) pada matra Gunung Hutan, Panjat Tebing, Susur Gua, dan Arung Jeram melalui riset serta ekspedisi berkala.',
                'Kesiapsiagaan SAR & Pengabdian Kemanusiaan: Membangun kapasitas respons cepat dalam operasi pencarian dan pertolongan (Search and Rescue) serta bakti sosial bagi masyarakat di wilayah rawan bencana.',
                'Advokasi & Konservasi Ekologi Nusantara: Melakukan aksi nyata pelestarian hutan, rehabilitasi daerah aliran sungai, edukasi lingkungan, serta kampanye pendakian nir-sampah (zero waste expedition).',
            ]),
            'alamat' => 'Jl. Hayam Wuruk No. 34-38, Kota Bandung',
            'email' => null,
            'telepon' => null,
            'whatsapp' => null,
            'instagram_url' => 'https://www.instagram.com/semar_rimba/',
            'tiktok_url' => null,
            'google_maps_url' => null,
            'logo_url' => null,
            'logo_public_id' => null,
        ];

        $profile = OrganizationProfile::query()->orderBy('id')->first();

        if ($profile !== null) {
            $profile->update($attributes);

            return;
        }

        OrganizationProfile::create($attributes);
    }
}
