<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function doLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if (empty($username) || empty($password)) {
            return redirect()->route('login')
                ->with('error', 'Username dan password wajib diisi!');
        }

        session(['username' => $username]);

        return redirect()->route('dashboard');
    }

public function dashboard()
{
    $username = session('username', 'Guest');

    $stats = [
        ['label' => 'Total Sparepart', 'value' => '100',  'color' => 'red'],
        ['label' => 'Total Stok',      'value' => '3.521', 'color' => 'yellow'],
        ['label' => 'Kategori',        'value' => '19',   'color' => 'blue'],
        ['label' => 'Produk Import',   'value' => '54',   'color' => 'orange'],
    ];

    return view('dashboard', compact('username', 'stats'));
}

public function pengelolaan(Request $request)
{
    $username = session('username', 'Guest');

    $produk = [
        ['id' => 'SP-001', 'nama' => 'Kampas Rem Depan Brembo',              'kategori' => 'Pengereman',  'stok' => 120, 'harga' => 45000,   'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-002', 'nama' => 'Oli Mesin Yamalube 10W-40',            'kategori' => 'Pelumas',     'stok' => 85,  'harga' => 65000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-003', 'nama' => 'Busi NGK CR7HSA',                      'kategori' => 'Pengapian',   'stok' => 200, 'harga' => 28000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-004', 'nama' => 'Filter Udara K&N Racing Hi-Flow',      'kategori' => 'Filter',      'stok' => 60,  'harga' => 55000,   'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-005', 'nama' => 'Rantai DID 428 Gold Racing',           'kategori' => 'Transmisi',   'stok' => 8,   'harga' => 115000,  'negara' => '🇻🇳', 'badge' => 'Low Stock'],
        ['id' => 'SP-006', 'nama' => 'Kampas Kopling Racing TK Set',         'kategori' => 'Kopling',     'stok' => 55,  'harga' => 78000,   'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-007', 'nama' => 'Knalpot Racing Akrapovic Slip-On',     'kategori' => 'Exhaust',     'stok' => 12,  'harga' => 2400000, 'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-008', 'nama' => 'Suspensi Belakang YSS G-Sport',        'kategori' => 'Suspensi',    'stok' => 9,   'harga' => 1850000, 'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-009', 'nama' => 'Velg TDR Racing Spoke 17 inch',        'kategori' => 'Velg & Ban',  'stok' => 6,   'harga' => 1200000, 'negara' => '🇲🇾', 'badge' => 'Import'],
        ['id' => 'SP-010', 'nama' => 'ECU Racing BRT Dual Band',             'kategori' => 'Elektrikal',  'stok' => 20,  'harga' => 950000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-011', 'nama' => 'Karburator Keihin PE28',               'kategori' => 'Mesin',       'stok' => 15,  'harga' => 650000,  'negara' => '🇵🇭', 'badge' => 'Import'],
        ['id' => 'SP-012', 'nama' => 'Camshaft Racing HRP',                  'kategori' => 'Mesin',       'stok' => 5,   'harga' => 780000,  'negara' => '🇮🇩', 'badge' => 'Low Stock'],
        ['id' => 'SP-013', 'nama' => 'Setang Fatbar Renthal Twinwall',       'kategori' => 'Kemudi',      'stok' => 9,   'harga' => 1100000, 'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-014', 'nama' => 'Stang Jepit CNC Aluminium 22mm',       'kategori' => 'Kemudi',      'stok' => 14,  'harga' => 275000,  'negara' => '🇵🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-015', 'nama' => 'Piston Kit Racing Izumi 57mm',         'kategori' => 'Mesin',       'stok' => 30,  'harga' => 420000,  'negara' => '🇻🇳', 'badge' => 'Import'],
        ['id' => 'SP-016', 'nama' => 'Master Rem Radial CNC Racing',         'kategori' => 'Pengereman',  'stok' => 18,  'harga' => 580000,  'negara' => '🇲🇾', 'badge' => 'Import'],
        ['id' => 'SP-017', 'nama' => 'Sokbreker Depan Öhlins RXF',           'kategori' => 'Suspensi',    'stok' => 4,   'harga' => 3200000, 'negara' => '🇹🇭', 'badge' => 'Low Stock'],
        ['id' => 'SP-018', 'nama' => 'CDI Racing Rextor Adjustable',         'kategori' => 'Elektrikal',  'stok' => 22,  'harga' => 385000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-019', 'nama' => 'Ban IRC Road Winner 70/90-17',         'kategori' => 'Velg & Ban',  'stok' => 50,  'harga' => 195000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-020', 'nama' => 'Koil Racing Dyteco High Voltage',      'kategori' => 'Pengapian',   'stok' => 35,  'harga' => 145000,  'negara' => '🇵🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-021', 'nama' => 'Shock Absorber KYB Excel-G',           'kategori' => 'Suspensi',    'stok' => 25,  'harga' => 680000,  'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-022', 'nama' => 'Gear Set Racing SSS 14-36',            'kategori' => 'Transmisi',   'stok' => 40,  'harga' => 185000,  'negara' => '🇵🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-023', 'nama' => 'Manifold Intake Racing CNC',           'kategori' => 'Mesin',       'stok' => 12,  'harga' => 320000,  'negara' => '🇻🇳', 'badge' => 'Import'],
        ['id' => 'SP-024', 'nama' => 'Oli Garpu Shell Advance AX7',          'kategori' => 'Pelumas',     'stok' => 75,  'harga' => 48000,   'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-025', 'nama' => 'Knalpot Yoshimura R-77 Full System',   'kategori' => 'Exhaust',     'stok' => 7,   'harga' => 3800000, 'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-026', 'nama' => 'Velg Rossi Racing CNC 17 inch',        'kategori' => 'Velg & Ban',  'stok' => 10,  'harga' => 1450000, 'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-027', 'nama' => 'Ban FDR Sport XR 80/90-17',            'kategori' => 'Velg & Ban',  'stok' => 65,  'harga' => 175000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-028', 'nama' => 'Throttle Body Racing 28mm',            'kategori' => 'Mesin',       'stok' => 8,   'harga' => 890000,  'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-029', 'nama' => 'Busi Iridium NGK LMAR8AI-10',          'kategori' => 'Pengapian',   'stok' => 150, 'harga' => 95000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-030', 'nama' => 'Rantai RK 428MXZ Gold Series',         'kategori' => 'Transmisi',   'stok' => 45,  'harga' => 135000,  'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-031', 'nama' => 'Kampas Rem Belakang EBC Racing',       'kategori' => 'Pengereman',  'stok' => 90,  'harga' => 38000,   'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-032', 'nama' => 'Radiator Racing Aluminum Fluidyne',    'kategori' => 'Pendingin',   'stok' => 6,   'harga' => 1250000, 'negara' => '🇻🇳', 'badge' => 'Low Stock'],
        ['id' => 'SP-033', 'nama' => 'Fuel Pump Racing Walbro 255lph',       'kategori' => 'Elektrikal',  'stok' => 11,  'harga' => 750000,  'negara' => '🇵🇭', 'badge' => 'Import'],
        ['id' => 'SP-034', 'nama' => 'Air Funnel Racing 28mm Flared',        'kategori' => 'Filter',      'stok' => 30,  'harga' => 125000,  'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-035', 'nama' => 'Stiker Racing Livery HRC Full Set',    'kategori' => 'Aksesoris',   'stok' => 200, 'harga' => 85000,   'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-036', 'nama' => 'Cover Engine CNC Kiri Kanan',          'kategori' => 'Bodi',        'stok' => 18,  'harga' => 340000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-037', 'nama' => 'Footstep Racing CNC Adjustable',       'kategori' => 'Aksesoris',   'stok' => 22,  'harga' => 480000,  'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-038', 'nama' => 'Spion Racing Oval CNC Mirror',         'kategori' => 'Aksesoris',   'stok' => 40,  'harga' => 95000,   'negara' => '🇻🇳', 'badge' => 'Bestseller'],
        ['id' => 'SP-039', 'nama' => 'Lampu LED Projector H4 6000K',         'kategori' => 'Elektrikal',  'stok' => 55,  'harga' => 185000,  'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-040', 'nama' => 'Speedometer Digital Racing Koso',      'kategori' => 'Elektrikal',  'stok' => 14,  'harga' => 650000,  'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-041', 'nama' => 'Tutup Bensin Racing CNC Billet',       'kategori' => 'Bodi',        'stok' => 25,  'harga' => 145000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-042', 'nama' => 'Behel Racing Undertail CNC',           'kategori' => 'Bodi',        'stok' => 10,  'harga' => 285000,  'negara' => '🇵🇭', 'badge' => 'Import'],
        ['id' => 'SP-043', 'nama' => 'Pelindung Radiator Guard',             'kategori' => 'Pendingin',   'stok' => 20,  'harga' => 175000,  'negara' => '🇻🇳', 'badge' => 'Import'],
        ['id' => 'SP-044', 'nama' => 'Pully Racing Mio Fino Variator',       'kategori' => 'Transmisi',   'stok' => 35,  'harga' => 220000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-045', 'nama' => 'V-Belt Racing Gates Carbon',           'kategori' => 'Transmisi',   'stok' => 45,  'harga' => 165000,  'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-046', 'nama' => 'Roller Racing Mio 10gr Kawahara',      'kategori' => 'Transmisi',   'stok' => 80,  'harga' => 45000,   'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-047', 'nama' => 'Per CVT Racing Kitaco 1500rpm',        'kategori' => 'Transmisi',   'stok' => 60,  'harga' => 55000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-048', 'nama' => 'Knalpot FMF Powerbomb Header',         'kategori' => 'Exhaust',     'stok' => 5,   'harga' => 2850000, 'negara' => '🇹🇭', 'badge' => 'Low Stock'],
        ['id' => 'SP-049', 'nama' => 'Shock Depan Upside Down WP 43mm',      'kategori' => 'Suspensi',    'stok' => 4,   'harga' => 4500000, 'negara' => '🇻🇳', 'badge' => 'Low Stock'],
        ['id' => 'SP-050', 'nama' => 'Swing Arm Racing CNC Aluminium',       'kategori' => 'Rangka',      'stok' => 3,   'harga' => 2200000, 'negara' => '🇹🇭', 'badge' => 'Low Stock'],
        ['id' => 'SP-051', 'nama' => 'Pelumas Rantai Motul Chain Lube',      'kategori' => 'Pelumas',     'stok' => 110, 'harga' => 42000,   'negara' => '🇫🇷', 'badge' => 'Import'],
        ['id' => 'SP-052', 'nama' => 'Oil Cooler Racing Setrab 19 Row',      'kategori' => 'Pendingin',   'stok' => 7,   'harga' => 980000,  'negara' => '🇲🇾', 'badge' => 'Import'],
        ['id' => 'SP-053', 'nama' => 'Cover Knalpot Carbon Fiber Heat',      'kategori' => 'Exhaust',     'stok' => 28,  'harga' => 125000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-054', 'nama' => 'Rem Cakram Depan Galfer Wave',         'kategori' => 'Pengereman',  'stok' => 16,  'harga' => 580000,  'negara' => '🇵🇭', 'badge' => 'Import'],
        ['id' => 'SP-055', 'nama' => 'Handgrip Racing Domino XM2',           'kategori' => 'Kemudi',      'stok' => 70,  'harga' => 95000,   'negara' => '🇻🇳', 'badge' => 'Bestseller'],
        ['id' => 'SP-056', 'nama' => 'Selang Rem Stainless Braided',         'kategori' => 'Pengereman',  'stok' => 33,  'harga' => 145000,  'negara' => '🇲🇾', 'badge' => 'Import'],
        ['id' => 'SP-057', 'nama' => 'Blok Silinder Racing 58mm Bore',       'kategori' => 'Mesin',       'stok' => 8,   'harga' => 1350000, 'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-058', 'nama' => 'Klep Racing Titanium Inlet 28mm',      'kategori' => 'Mesin',       'stok' => 15,  'harga' => 285000,  'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-059', 'nama' => 'Per Klep Racing Kitaco Titanium',      'kategori' => 'Mesin',       'stok' => 40,  'harga' => 145000,  'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-060', 'nama' => 'Noken As Racing HRP 270 Derajat',      'kategori' => 'Mesin',       'stok' => 6,   'harga' => 950000,  'negara' => '🇮🇩', 'badge' => 'Low Stock'],
        ['id' => 'SP-061', 'nama' => 'Kopling Manual Racing Vixion',         'kategori' => 'Kopling',     'stok' => 22,  'harga' => 380000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-062', 'nama' => 'Per Kopling Racing Kawahara',          'kategori' => 'Kopling',     'stok' => 50,  'harga' => 65000,   'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-063', 'nama' => 'Bearing Roda Depan SKF 6301',          'kategori' => 'Rangka',      'stok' => 90,  'harga' => 35000,   'negara' => '🇸🇪', 'badge' => 'Import'],
        ['id' => 'SP-064', 'nama' => 'Seal Garpu Racing 33mm NOK',           'kategori' => 'Suspensi',    'stok' => 75,  'harga' => 28000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-065', 'nama' => 'Minyak Rem Castrol React SRF',         'kategori' => 'Pelumas',     'stok' => 48,  'harga' => 95000,   'negara' => '🇬🇧', 'badge' => 'Import'],
        ['id' => 'SP-066', 'nama' => 'Baut Racing Titanium M6 Set',          'kategori' => 'Aksesoris',   'stok' => 100, 'harga' => 185000,  'negara' => '🇹🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-067', 'nama' => 'Tutup Valve CNC Billet Anodize',       'kategori' => 'Mesin',       'stok' => 35,  'harga' => 75000,   'negara' => '🇻🇳', 'badge' => 'Bestseller'],
        ['id' => 'SP-068', 'nama' => 'Kipas Radiator Racing Electric',       'kategori' => 'Pendingin',   'stok' => 12,  'harga' => 285000,  'negara' => '🇲🇾', 'badge' => 'Import'],
        ['id' => 'SP-069', 'nama' => 'Thermostat Racing 71 Derajat',         'kategori' => 'Pendingin',   'stok' => 20,  'harga' => 95000,   'negara' => '🇵🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-070', 'nama' => 'Air Filter Racing Twin Air',           'kategori' => 'Filter',      'stok' => 28,  'harga' => 185000,  'negara' => '🇻🇳', 'badge' => 'Import'],
        ['id' => 'SP-071', 'nama' => 'Fairing Kit Full Racing CBR150',       'kategori' => 'Bodi',        'stok' => 5,   'harga' => 3500000, 'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-072', 'nama' => 'Windshield Racing Double Bubble',      'kategori' => 'Bodi',        'stok' => 18,  'harga' => 285000,  'negara' => '🇹🇭', 'badge' => 'Import'],
        ['id' => 'SP-073', 'nama' => 'Tail Tidy Undertail Eliminator',       'kategori' => 'Bodi',        'stok' => 22,  'harga' => 195000,  'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-074', 'nama' => 'Seat Cover Racing Kulit Sintetis',     'kategori' => 'Bodi',        'stok' => 30,  'harga' => 145000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-075', 'nama' => 'Tangki BBM Racing Aluminum 4L',        'kategori' => 'Bodi',        'stok' => 4,   'harga' => 2800000, 'negara' => '🇻🇳', 'badge' => 'Low Stock'],
        ['id' => 'SP-076', 'nama' => 'Knalpot Leo Vince LV-10 Black',        'kategori' => 'Exhaust',     'stok' => 9,   'harga' => 2100000, 'negara' => '🇮🇹', 'badge' => 'Import'],
        ['id' => 'SP-077', 'nama' => 'Header Pipe Stainless Racing 42mm',    'kategori' => 'Exhaust',     'stok' => 14,  'harga' => 580000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-078', 'nama' => 'Knalpot Two Brothers M2 Carbon',       'kategori' => 'Exhaust',     'stok' => 3,   'harga' => 4200000, 'negara' => '🇵🇭', 'badge' => 'Low Stock'],
        ['id' => 'SP-079', 'nama' => 'Tuas Rem Kopling Lipat CNC Set',       'kategori' => 'Kemudi',      'stok' => 55,  'harga' => 125000,  'negara' => '🇹🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-080', 'nama' => 'Setir Racing Bar End Mirror CNC',      'kategori' => 'Kemudi',      'stok' => 28,  'harga' => 185000,  'negara' => '🇻🇳', 'badge' => 'Bestseller'],
        ['id' => 'SP-081', 'nama' => 'Frame Slider Crash Protector CNC',     'kategori' => 'Rangka',      'stok' => 40,  'harga' => 285000,  'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-082', 'nama' => 'Engine Guard Pelindung Mesin CNC',     'kategori' => 'Rangka',      'stok' => 16,  'harga' => 380000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-083', 'nama' => 'Rantai Keteng Racing Morse',           'kategori' => 'Mesin',       'stok' => 35,  'harga' => 95000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-084', 'nama' => 'Tensioner Rantai Keteng Racing',       'kategori' => 'Mesin',       'stok' => 28,  'harga' => 75000,   'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-085', 'nama' => 'Gasket Set Racing Full Athena',        'kategori' => 'Mesin',       'stok' => 20,  'harga' => 225000,  'negara' => '🇵🇭', 'badge' => 'Import'],
        ['id' => 'SP-086', 'nama' => 'Cop Busi Racing NGK Silicone',         'kategori' => 'Pengapian',   'stok' => 85,  'harga' => 35000,   'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-087', 'nama' => 'Regulator Kiprok Racing Shindengen',   'kategori' => 'Elektrikal',  'stok' => 22,  'harga' => 285000,  'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-088', 'nama' => 'Aki Kering YTZ Racing MF 5Ah',        'kategori' => 'Elektrikal',  'stok' => 30,  'harga' => 185000,  'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-089', 'nama' => 'Kabel Body Racing Full Set',           'kategori' => 'Elektrikal',  'stok' => 15,  'harga' => 345000,  'negara' => '🇻🇳', 'badge' => 'Bestseller'],
        ['id' => 'SP-090', 'nama' => 'Sensor TPS Racing Injeksi',            'kategori' => 'Elektrikal',  'stok' => 10,  'harga' => 425000,  'negara' => '🇲🇾', 'badge' => 'Import'],
        ['id' => 'SP-091', 'nama' => 'Oli Transmisi Motul Gear 300',         'kategori' => 'Pelumas',     'stok' => 60,  'harga' => 85000,   'negara' => '🇫🇷', 'badge' => 'Import'],
        ['id' => 'SP-092', 'nama' => 'Pelumas Kopling Castrol Power 1',      'kategori' => 'Pelumas',     'stok' => 45,  'harga' => 72000,   'negara' => '🇬🇧', 'badge' => 'Import'],
        ['id' => 'SP-093', 'nama' => 'Cairan Radiator Racing Prestone',      'kategori' => 'Pendingin',   'stok' => 70,  'harga' => 45000,   'negara' => '🇲🇾', 'badge' => 'Bestseller'],
        ['id' => 'SP-094', 'nama' => 'Ban Belakang Pirelli Diablo SC',       'kategori' => 'Velg & Ban',  'stok' => 12,  'harga' => 985000,  'negara' => '🇮🇹', 'badge' => 'Import'],
        ['id' => 'SP-095', 'nama' => 'Ban Depan Michelin Power GP 110',      'kategori' => 'Velg & Ban',  'stok' => 10,  'harga' => 875000,  'negara' => '🇫🇷', 'badge' => 'Import'],
        ['id' => 'SP-096', 'nama' => 'Pelek Racing Excel Takasago 17"',      'kategori' => 'Velg & Ban',  'stok' => 6,   'harga' => 1650000, 'negara' => '🇯🇵', 'badge' => 'Import'],
        ['id' => 'SP-097', 'nama' => 'Jari-Jari Racing Stainless 17"',       'kategori' => 'Velg & Ban',  'stok' => 24,  'harga' => 285000,  'negara' => '🇻🇳', 'badge' => 'Bestseller'],
        ['id' => 'SP-098', 'nama' => 'Pelindung Rantai Carbon Fiber',        'kategori' => 'Transmisi',   'stok' => 32,  'harga' => 95000,   'negara' => '🇹🇭', 'badge' => 'Bestseller'],
        ['id' => 'SP-099', 'nama' => 'Sprocket Racing Aluminum 7075 T6',     'kategori' => 'Transmisi',   'stok' => 28,  'harga' => 175000,  'negara' => '🇮🇩', 'badge' => 'Bestseller'],
        ['id' => 'SP-100', 'nama' => 'Power Commander V Racing Dynojet',     'kategori' => 'Elektrikal',  'stok' => 5,   'harga' => 3850000, 'negara' => '🇵🇭', 'badge' => 'Low Stock'],
    ];

    return view('pengelolaan', compact('username', 'produk'));
}

public function profile()
{
    $username = session('username', 'Guest');

    $profileData = [
        'nama'      => $username,
        'role'      => 'Administrator',
        'toko'      => 'NGO Speedshop',
        'lokasi'    => 'Jember, East Java, Indonesia',
        'bergabung' => 'April 2024',
        'email'     => strtolower(str_replace(' ', '.', $username)) . '@ngospeedshop.com',
        'telp'      => '+62 812-3456-7890',
        'spesialis' => ['Modif Motor', 'Racing Parts', 'Custom Build', 'Asian Market'],
    ];

    $aktivitas = [
        ['waktu' => '10 menit lalu', 'aksi' => 'Menambah stok Knalpot Akrapovic sebanyak 5 unit'],
        ['waktu' => '1 jam lalu',    'aksi' => 'Memproses pesanan #ORD-002 dari Ahmad R.'],
        ['waktu' => '3 jam lalu',    'aksi' => 'Update harga Suspensi YSS G-Sport'],
        ['waktu' => 'Kemarin',       'aksi' => 'Menyelesaikan 8 transaksi penjualan'],
        ['waktu' => '2 hari lalu',   'aksi' => 'Menambah 3 produk baru kategori Mesin'],
    ];

    return view('profile', compact('username', 'profileData', 'aktivitas'));
}

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')
            ->with('success', 'Berhasil logout!');
    }
}