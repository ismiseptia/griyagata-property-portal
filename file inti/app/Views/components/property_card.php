<!-- Property Card — Soft Blue Premium -->
<?php
$harga = $property['harga'];
if ($harga >= 1000000000) {
    $hargaFormatted = 'Rp ' . number_format($harga / 1000000000, 2, ',', '.') . ' M';
} else {
    $hargaFormatted = 'Rp ' . number_format($harga / 1000000, 0, ',', '.') . ' Jt';
}
$cicilan   = ($harga >= 1000000000) ? '~12 Jt/bln' : '~5 Jt/bln';
$propertyId = $property['id'] ?? ($index + 1);
$detailUrl = base_url('properti/detail/' . $propertyId);

// Check if user is Premium
$isPremium = session()->get('logged_in') && session()->get('is_premium') == 1;

// Image Fallback Logic
$gambar = $property['gambar'] ?? '';
$imgSrc = '';
$arrayGambar = [
    'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600607687940-4e2a09615d2f?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600566753190-17f0bb2a6c3e?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1512915922686-57c11dde9b6b?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1602941525421-8f8b81d3edbb?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1502005229762-fc1b2381f083?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1448630360428-654a95b93fc1?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1513584684374-8bab748fbf90?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1516455590571-18256e5bb9ff?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1469022563428-aa04fef9f5a2?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1515263487990-61b07816b324?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1537726253471-2b36f52e8d98?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1501183007986-d0d080b147f9?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1558036117-15d82a90b9b1?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600210491892-03d54c0aaf87?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1523217582562-09d0def993a6?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1592595896551-12b371d546d5?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1560184897-ae75f418493e?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1549517045-bc93de075e53?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1554995207-11ee2126b743?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1618219908412-a29a1bb7b86e?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1588880331179-bc9b93a8b5d8?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1527030280862-64139fbe04ca?auto=format&fit=crop&w=600&q=80'
];

$indexGambar = ($propertyId * 7 + (int)substr((string)$harga, 0, 2)) % count($arrayGambar);
$fallbackSrc = $arrayGambar[$indexGambar];

if (!empty($gambar) && $gambar !== 'default.jpg') {
    if (filter_var($gambar, FILTER_VALIDATE_URL)) {
        $imgSrc = $gambar;
    } else {
        if (file_exists(FCPATH . 'uploads/properti/' . $gambar)) {
            $imgSrc = base_url('uploads/properti/' . $gambar);
        } elseif (file_exists(FCPATH . 'uploads/property_photos/' . $gambar)) {
            $imgSrc = base_url('uploads/property_photos/' . $gambar);
        } elseif (file_exists(FCPATH . 'uploads/' . $gambar)) {
            $imgSrc = base_url('uploads/' . $gambar);
        } else {
            $imgSrc = $fallbackSrc;
        }
    }
} else {
    $imgSrc = $fallbackSrc;
}
?>
<article class="property-card group flex flex-col h-full rounded-3xl overflow-hidden glass-card-premium"
         data-aos="fade-up" data-aos-delay="<?= $index * 80 ?>">

    <!-- Image -->
    <div class="relative overflow-hidden aspect-[4/3] bg-[#EEF4FF] shrink-0">
        <!-- Status Badge -->
        <div class="absolute top-3.5 left-3.5 z-10 flex gap-2 flex-wrap">
            <span class="px-3 py-1 text-white text-[10px] font-extrabold uppercase tracking-widest rounded-full shadow-sm" style="background: linear-gradient(90deg, #123DFF, #4F7DFF);">
                Dijual
            </span>
            <?php if (($index + 1) % 2 === 0): ?>
            <span class="px-3 py-1 bg-amber-400 text-white text-[10px] font-extrabold rounded-full shadow-sm flex items-center gap-1 border border-amber-200/50">
                💎 Premium
            </span>
            <?php endif; ?>
        </div>

        <img src="<?= $imgSrc ?>"
             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80';"
             alt="<?= esc($property['judul']) ?>"
             class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-700 select-none pointer-events-none"
             style="transition: transform 0.65s cubic-bezier(.22,.68,0,1.1);" />

        <!-- Gradient fade at bottom -->
        <div class="absolute inset-x-0 bottom-0 h-16 pointer-events-none"
             style="background: linear-gradient(to top, rgba(15,23,42,0.22), transparent);"></div>
    </div>

    <!-- Details -->
    <div class="flex flex-col flex-1 p-6 gap-4">

        <!-- Price -->
        <div class="flex items-baseline justify-between gap-2 flex-wrap">
            <span class="text-xl font-black text-[#123DFF] leading-none"><?= $hargaFormatted ?></span>
            <span class="text-[10px] font-bold text-[#475569] uppercase tracking-wide"><?= $cicilan ?></span>
        </div>

        <!-- Title & Location -->
        <div class="space-y-1 flex-1">
            <h4 class="text-sm font-extrabold text-[#0F172A] line-clamp-2 leading-snug group-hover:text-[#123DFF] transition-colors duration-200">
                <?= esc($property['judul']) ?>
            </h4>
            <p class="text-[11px] font-semibold text-[#475569] flex items-center gap-1.5">
                <i class="fa-solid fa-location-dot text-[#7EA6FF] text-[10px]"></i>
                <?= esc($property['lokasi']) ?>
            </p>
        </div>

        <!-- Specs Row (Premium Conditional) -->
        <?php if ($isPremium): ?>
        <div class="flex items-center gap-4 py-3 border-y text-[11px] font-semibold text-[#475569] w-full"
             style="border-color: rgba(120, 160, 255, 0.20);">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-bed text-[#7EA6FF] text-xs"></i>
                <?= esc($property['kamar_tidur']) ?> KT
            </span>
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-bath text-[#7EA6FF] text-xs"></i>
                <?= esc($property['kamar_mandi']) ?> KM
            </span>
            <?php if ($property['luas_tanah'] > 0): ?>
            <span class="flex items-center gap-1 text-[#475569]">
                <span class="text-[#7EA6FF] font-bold text-[10px]">LT</span> <?= esc($property['luas_tanah']) ?> m²
            </span>
            <?php endif; ?>
            <span class="flex items-center gap-1 text-[#475569]">
                <span class="text-[#7EA6FF] font-bold text-[10px]">LB</span> <?= esc($property['luas_bangunan']) ?> m²
            </span>
        </div>
        <?php else: ?>
        <div class="flex items-center justify-between py-3.5 border-y text-[11px] font-extrabold text-amber-600 bg-amber-50/40 px-3.5 rounded-2xl border border-amber-200/30 w-full select-none">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-lock text-xs text-amber-500"></i> Spesifikasi Terkunci
            </span>
            <span class="text-[9px] font-black uppercase tracking-wider text-amber-500">Premium Only</span>
        </div>
        <?php endif; ?>

        <!-- CTA Button (Premium Conditional) -->
        <?php if ($isPremium): ?>
        <button @click.prevent="openPropertyDetail('<?= $detailUrl ?>')"
                class="w-full py-3.5 rounded-2xl text-xs font-extrabold uppercase tracking-widest text-white flex items-center justify-center gap-2 transition-all duration-300 active:scale-95 shadow-lg bg-emerald-600 hover:bg-emerald-700"
                style="background: linear-gradient(135deg, #10B981 0%, #059669 50%, #047857 100%); box-shadow: 0 4px 18px rgba(16, 185, 129, 0.25);"
                onmouseover="this.style.background='linear-gradient(135deg, #34D399 0%, #10B981 60%, #059669 100%)'; this.style.boxShadow='0 8px 28px rgba(16, 185, 129, 0.40)';"
                onmouseout="this.style.background='linear-gradient(135deg, #10B981 0%, #059669 50%, #047857 100%)'; this.style.boxShadow='0 4px 18px rgba(16, 185, 129, 0.25)';"
            >BACA SELENGKAPNYA <i class="fa-solid fa-chevron-right text-[9px]"></i>
        </button>
        <?php else: ?>
        <button @click.prevent="showPremiumModal = true; selectedPropertyUrl = '<?= $detailUrl ?>'"
                class="w-full py-3.5 rounded-2xl text-xs font-extrabold uppercase tracking-widest text-white flex items-center justify-center gap-2 transition-all duration-300 active:scale-95 shadow-lg"
                style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%); box-shadow: 0 4px 18px rgba(245, 158, 11, 0.25);"
                onmouseover="this.style.background='linear-gradient(135deg, #FBBF24 0%, #F59E0B 60%, #D97706 100%)'; this.style.boxShadow='0 8px 28px rgba(245, 158, 11, 0.40)';"
                onmouseout="this.style.background='linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%)'; this.style.boxShadow='0 4px 18px rgba(245, 158, 11, 0.25)';"
            >Buka dengan Premium <i class="fa-solid fa-lock text-[9px] ml-1"></i>
        </button>
        <?php endif; ?>

    </div>
</article>
