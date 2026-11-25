<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    .step-content { display: none; }
    .step-content.active { display: block; animation: fadeIn 0.5s; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    
    .pilihan-label { cursor: pointer; transition: 0.3s; }
    /* Hanya warna untuk jawaban USER, bukan kunci jawaban */
    .user-benar { background-color: #d1e7dd !important; border-color: #badbcc !important; color: #0f5132; }
    .user-salah { background-color: #f8d7da !important; border-color: #f5c2c7 !important; color: #842029; }
</style>

<div class="container pb-5">
    
    <div class="card mb-4 shadow-sm border-0 bg-primary text-white">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="m-0">Pretest Pertemuan <?= $sesi['pertemuan_ke'] ?></h5>
                <small>Soal <span id="nomor-sekarang"><?= ($mulai_dari ?? 0) + 1 ?></span> dari <?= count($soal) ?></small>
            </div>
            <div class="text-end">
                <div class="fs-4 fw-bold" id="timer">00:00</div>
                <small>Kesempatan Salah: <span id="sisa-nyawa"><?= 5 - (isset($salah_awal) ? (int)$salah_awal : 0) ?></span>x Lagi</small>
            </div>
        </div>
    </div>

    <div id="wizard-container">
        <?php foreach($soal as $index => $s): ?>
        <?php $jl = $jawaban_tersimpan[$s['id']] ?? null; ?>
        <div class="step-content <?= $index == ($mulai_dari ?? 0) ? 'active' : '' ?>" id="step-<?= $index ?>" data-idsoal="<?= $s['id'] ?>">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    
                    <p class="fs-5 mb-3 fw-bold"><?= nl2br(esc($s['pertanyaan'])) ?></p>
                    
                    <?php if($s['gambar']): ?>
                        <div class="text-center mb-4">
                            <img src="<?= base_url('uploads/soal/'.$s['gambar']) ?>" class="img-fluid rounded border" style="max-height: 250px;">
                        </div>
                    <?php endif; ?>

                    <div class="list-group list-group-flush" id="group-jawaban-<?= $index ?>">
                        <?php 
                            $opsi = ['A', 'B', 'C', 'D'];
                            foreach($opsi as $op): 
                                $teksOpsi = $s['opsi_'.strtolower($op)];
                                $gambarOpsi = $s['gambar_'.strtolower($op)]; // Ambil nama file gambar opsi
                        ?>
                        <label class="list-group-item pilihan-label rounded mb-2 border<?= ($jl && ($jl['jawaban'] ?? null) == $op) ? ($jl['benar'] ? ' user-benar' : ' user-salah') : '' ?>" id="label-<?= $index ?>-<?= $op ?>">
                            <div class="d-flex align-items-center">
                                <input class="form-check-input me-3 radio-jawaban" type="radio" name="jawaban_<?= $index ?>" value="<?= $op ?>"<?= $jl ? ' disabled' : '' ?><?= ($jl && ($jl['jawaban'] ?? null) == $op) ? ' checked' : '' ?>>
                                
                                <div class="w-100">
                                    <span class="fw-bold"><?= $op ?>.</span> <?= esc($teksOpsi) ?>
                                    
                                    <?php if(!empty($gambarOpsi)): ?>
                                        <div class="mt-2">
                                            <img src="<?= base_url('uploads/soal/'.$gambarOpsi) ?>" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($jl): ?>
                    <div class="alert mt-3 <?= $jl['benar'] ? 'alert-success' : 'alert-danger' ?>" id="feedback-<?= $index ?>">
                        <?php if ($jl['benar']): ?><strong><i class="bi bi-check-circle"></i> Benar!</strong><?php else: ?><strong><i class="bi bi-x-circle"></i> Salah!</strong> Jawaban Anda kurang tepat.<?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert mt-3" id="feedback-<?= $index ?>" style="display: none;"></div>
                    <?php endif; ?>

                </div>
                <div class="card-footer bg-white p-3 text-end">
                    <button class="btn btn-primary btn-lg px-4 btn-cek"<?= $jl ? ' style="display:none;"' : '' ?> onclick="cekJawaban(<?= $index ?>)">
                        Cek Jawaban <i class="bi bi-arrow-right"></i>
                    </button>
                    
                    <button class="btn btn-secondary btn-lg px-4 btn-next" id="btn-next-<?= $index ?>" style="<?= ($jl && $index < count($soal) - 1) ? '' : 'display:none;' ?>" onclick="nextSoal(<?= $index ?>)">
                        Lanjut <i class="bi bi-chevron-right"></i>
                    </button>

                    <button class="btn btn-success btn-lg px-4 btn-finish" id="btn-finish-<?= $index ?>" style="<?= ($jl && $index == count($soal) - 1) ? '' : 'display:none;' ?>" onclick="finishUjian()">
                        Selesai <i class="bi bi-check-circle"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<form id="formFinal" action="<?= base_url('pretest/submit') ?>" method="post"></form>
<form id="formGagal" action="<?= base_url('pretest/gagal_pretest') ?>" method="post"></form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let totalSoal = <?= count($soal) ?>;
    let salahCount = <?= isset($salah_awal) ? (int)$salah_awal : 0 ?>;
    let maxSalah = 5;
    
    // Simpan CSRF Token di variabel agar bisa diupdate dinamis
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    function cekJawaban(index) {
        let selected = $(`input[name='jawaban_${index}']:checked`).val();
        let idSoal = $(`#step-${index}`).data('idsoal');

        if (!selected) {
            alert("Pilih jawaban terlebih dahulu!");
            return;
        }

        // Disable input & button
        $(`#group-jawaban-${index} input`).attr('disabled', true);
        $(`#step-${index} .btn-cek`).hide(); 
        
        // Data yang dikirim
        let dataPost = {
            id_soal: idSoal,
            jawaban: selected
        };
        dataPost[csrfName] = csrfHash; // Pakai token dinamis

        $.ajax({
            url: "<?= base_url('pretest/ajax_check_jawaban') ?>",
            type: "POST",
            dataType: "json", // Pastikan terima JSON
            data: dataPost,
            success: function(response) {
                // UPDATE TOKEN (PENTING: Agar request berikutnya tidak 403 Forbidden)
                csrfHash = response.token;

                let feedback = $(`#feedback-${index}`);
                let labelDipilih = $(`#label-${index}-${selected}`);
                
                if (response.is_correct) {
                    // BENAR
                    labelDipilih.addClass('user-benar');
                    feedback.removeClass('alert-danger').addClass('alert-success')
                            .html('<strong><i class="bi bi-check-circle"></i> Benar!</strong>').show();
                } else {
                    // SALAH
                    salahCount++;
                    updateNyawa();
                    labelDipilih.addClass('user-salah');
                    
                    // Logic Baru: Cuma kasih tau salah, jangan kasih tau jawaban benar
                    feedback.removeClass('alert-success').addClass('alert-danger')
                            .html(`<strong><i class="bi bi-x-circle"></i> Salah!</strong> Jawaban Anda kurang tepat.`)
                            .show();
                }

                // Cek Nyawa
                if (response.total_salah >= maxSalah) {
                    setTimeout(function() {
                        alert("Kesempatan habis! Ujian otomatis dihentikan.");
                        $('#formFinal').submit(); // <--- GANTI JADI INI (Submit ke penilaian utama)
                    }, 1000);
                } else {
                    // Tampilkan tombol Next
                    if (index < totalSoal - 1) {
                        $(`#btn-next-${index}`).fadeIn();
                    } else {
                        $(`#btn-finish-${index}`).fadeIn();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                alert("Terjadi kesalahan sistem (AJAX Error). Coba refresh halaman.");
            }
        });
    }

    function nextSoal(currentIndex) {
        $(`#step-${currentIndex}`).removeClass('active');
        $(`#step-${currentIndex + 1}`).addClass('active');
        $('#nomor-sekarang').text(currentIndex + 2);
    }

    function finishUjian() {
        if(confirm('Kumpulkan Jawaban?')) {
            $('#formFinal').submit();
        }
    }

    function updateNyawa() {
        let sisa = maxSalah - salahCount;
        $('#sisa-nyawa').text(sisa);
        if(sisa <= 2) $('#sisa-nyawa').addClass('text-danger');
    }

    // Timer Logic
    let totalDetik = <?= isset($sisa_detik) ? (int)$sisa_detik : ((int)$durasi * 60) ?>;
    const timerElem = document.getElementById('timer');
    
    const hitungMundur = setInterval(function() {
        let m = Math.floor(totalDetik / 60);
        let s = totalDetik % 60;
        timerElem.innerHTML = (m<10?"0"+m:m) + ":" + (s<10?"0"+s:s);
        if (totalDetik <= 0) {
            clearInterval(hitungMundur);
            alert('Waktu Habis!');
            $('#formFinal').submit();
        } else { totalDetik--; }
    }, 1000);

    window.onbeforeunload = function() { return "Jangan refresh!"; };
    $('form').submit(function() { window.onbeforeunload = null; });
</script>
<?= $this->endSection(); ?>