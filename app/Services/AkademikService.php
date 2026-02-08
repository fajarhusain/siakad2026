<?php

namespace App\Services;

use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\MataKuliah;
use App\Models\Kelas;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\Cache;

class AkademikService
{
    // Cache TTL in seconds (1 hour)
    protected const CACHE_TTL = 3600;
    
    // --- Fakultas ---
    public function getAllFakultas() 
    { 
        return Cache::remember('master.fakultas', self::CACHE_TTL, function () {
            return Fakultas::all();
        });
    }
    
    public function createFakultas($data) 
    { 
        Cache::forget('master.fakultas');
        return Fakultas::create($data); 
    }
    
    // --- Prodi ---
    public function getAllProdi() 
    { 
        return Cache::remember('master.prodi', self::CACHE_TTL, function () {
            return Prodi::with('fakultas')->get();
        });
    }
    
    public function createProdi($data) 
    { 
        Cache::forget('master.prodi');
        return Prodi::create($data); 
    }

    // --- Mata Kuliah ---
public function getAllMataKuliah() 
{ 
    return Cache::remember('master.mata_kuliah', self::CACHE_TTL, function () {
        // TAMBAHKAN orderBy dan with jika perlu
        return MataKuliah::with('prodi') // jika dibutuhkan
            ->orderBy('kode_mk')
            ->get();
    });
}

public function createMataKuliah($data) 
{ 
    // Pastikan cache dibersihkan
    Cache::forget('master.mata_kuliah');
    
    // Juga bersihkan cache yang mungkin terkait
    Cache::forget('master.mata_kuliah.ordered');
    
    $mk = MataKuliah::create($data);
    
    // Pastikan cache di-refresh
    $this->getAllMataKuliah(); // Ini akan membuat cache baru
    
    return $mk;
}

public function updateMataKuliah($id, $data)
{
    Cache::forget('master.mata_kuliah');
    Cache::forget('master.mata_kuliah.ordered');
    
    $mk = MataKuliah::findOrFail($id);
    $mk->update($data);
    
    $this->getAllMataKuliah(); // Refresh cache
    return $mk;
}

public function deleteMataKuliah($id)
{
    Cache::forget('master.mata_kuliah');
    Cache::forget('master.mata_kuliah.ordered');
    
    $mk = MataKuliah::findOrFail($id);
    return $mk->delete();
}

public function getAllMataKuliahFresh()
{
    return MataKuliah::with('prodi')
        ->orderBy('kode_mk')
        ->get();
}

    // --- Tahun Akademik ---
    public function getActiveTahun() 
    { 
        return Cache::remember('master.tahun_aktif', self::CACHE_TTL, function () {
            return TahunAkademik::where('is_active', true)->first();
        });
    }
    
    public function activateTahun($id)
    {
        TahunAkademik::query()->update(['is_active' => false]); // Deactivate all
        $result = TahunAkademik::where('id', $id)->update(['is_active' => true]);
        Cache::forget('master.tahun_aktif');
        return $result;
    }

    // --- Kelas ---
    public function createKelas($data) {
        $data['kapasitas'] = $data['kapasitas'] ?? config('siakad.kelas_kapasitas_default');
        
        // Auto-assign active tahun akademik if not specified
        if (!isset($data['tahun_akademik_id'])) {
            $activeTA = TahunAkademik::where('is_active', true)->first();
            $data['tahun_akademik_id'] = $activeTA?->id;
        }
        
        return Kelas::create($data);
    }
    
    /**
     * Clear all master data caches
     */
    public function clearAllCache(): void
    {
        Cache::forget('master.fakultas');
        Cache::forget('master.prodi');
        Cache::forget('master.mata_kuliah');
        Cache::forget('master.tahun_aktif');
    }
}