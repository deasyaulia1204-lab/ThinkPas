document.addEventListener('DOMContentLoaded', function () {

    console.log('ThinkPas berhasil dimuat.');

    // Fungsi tampilkan/sembunyikan password
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    if (togglePassword && password) {
        togglePassword.addEventListener('click', function () {

            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';

            togglePassword.innerHTML = isPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

        });
    }

});
// KONFIRMASI HAPUS DATA KLIEN
document.addEventListener('DOMContentLoaded', function () {
    const modalHapus = document.getElementById('modalHapusKlien');

    if (modalHapus) {
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const tombol = event.relatedTarget;

            const url = tombol.getAttribute('data-delete-url');
            const nama = tombol.getAttribute('data-client-name');
            const kode = tombol.getAttribute('data-client-code');

            document.getElementById('formHapusKlien').action = url;
            document.getElementById('namaKlienHapus').textContent = nama;
            document.getElementById('kodeKlienHapus').textContent = kode;
        });
    }
});

function tampilkanTab(tab) {
    const kontenTabel = document.getElementById('kontenTabel');
    const kontenKalender = document.getElementById('kontenKalender');
    const tabTabel = document.getElementById('tabTabel');
    const tabKalender = document.getElementById('tabKalender');

    if (!kontenTabel || !kontenKalender) return;

    if (tab === 'kalender') {
        kontenTabel.hidden = true;
        kontenKalender.hidden = false;

        tabTabel.classList.remove('active');
        tabKalender.classList.add('active');
    } else {
        kontenTabel.hidden = false;
        kontenKalender.hidden = true;

        tabKalender.classList.remove('active');
        tabTabel.classList.add('active');
    }
}

// =========================================
// KALENDER JADWAL WAJIB LAPOR THINKPAS
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const calendarGrid = document.getElementById('calendarGrid');
    const labelBulan = document.getElementById('labelBulan');
    const tombolSebelumnya = document.getElementById('bulanSebelumnya');
    const tombolBerikutnya = document.getElementById('bulanBerikutnya');
    const calendarDetail = document.getElementById('calendarDetail');

    // Jika halaman bukan halaman jadwal, hentikan fungsi
    if (!calendarGrid || !labelBulan) return;

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    const hariIni = new Date();
    let bulanAktif = hariIni.getMonth();
    let tahunAktif = hariIni.getFullYear();

    function tampilkanKalender() {

        labelBulan.textContent =
            namaBulan[bulanAktif] + ' ' + tahunAktif;

        // Hapus tanggal lama, pertahankan nama hari
        calendarGrid.innerHTML = `
            <div>Min</div>
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div>Sab</div>
        `;

        const hariPertama = new Date(
            tahunAktif, bulanAktif, 1
        ).getDay();

        const jumlahHari = new Date(
            tahunAktif, bulanAktif + 1, 0
        ).getDate();

        // Sel kosong sebelum tanggal 1
        for (let i = 0; i < hariPertama; i++) {
            const kosong = document.createElement('div');
            kosong.classList.add('calendar-empty');
            calendarGrid.appendChild(kosong);
        }

        // Membuat tanggal kalender
        for (let tanggal = 1; tanggal <= jumlahHari; tanggal++) {

            const tanggalCell = document.createElement('div');
            tanggalCell.classList.add('calendar-date');

            const nomorTanggal = document.createElement('span');
            nomorTanggal.textContent = tanggal;

            tanggalCell.appendChild(nomorTanggal);
            
            // Mencari jadwal pada tanggal yang sedang dibuat
            const tanggalLengkap =
                tahunAktif + '-' +
                String(bulanAktif + 1).padStart(2, '0') + '-' +
                String(tanggal).padStart(2, '0');

            const jadwalTanggal = (window.dataJadwalKalender || [])
                .filter(function (jadwal) {
                    return jadwal.tanggal === tanggalLengkap;
                });

            // Menampilkan indikator jika ada jadwal
            if (jadwalTanggal.length > 0) {
                const indikator = document.createElement('div');
                indikator.classList.add('calendar-indicator');
                indikator.textContent = jadwalTanggal.length + ' jadwal';

                tanggalCell.appendChild(indikator);
            }

            // Tandai tanggal hari ini
            if (
                tanggal === hariIni.getDate() &&
                bulanAktif === hariIni.getMonth() &&
                tahunAktif === hariIni.getFullYear()
            ) {
                tanggalCell.classList.add('today');
            }

            // Pilih tanggal untuk melihat detail
            tanggalCell.addEventListener('click', function () {
                document.querySelectorAll('.calendar-date')
                    .forEach(function (item) {
                        item.classList.remove('selected');
                    });

                tanggalCell.classList.add('selected');

                let isiDetail = `
    <h6>Jadwal Tanggal ${tanggal} ${namaBulan[bulanAktif]} ${tahunAktif}</h6>
`;

if (jadwalTanggal.length > 0) {

    jadwalTanggal.forEach(function (jadwal) {
        isiDetail += `
            <div class="calendar-schedule-item">
                <strong>${escapeHtml(jadwal.nama_klien)}</strong>
                <small>${escapeHtml(jadwal.nomor_registrasi)}</small>
                <span>
                    <i class="bi bi-clock"></i>
                    ${escapeHtml(jadwal.jam)} WITA
                </span>
                <small>Status: ${escapeHtml(jadwal.status)}</small>
            </div>
        `;
    });

} else {
    isiDetail += `
        <p>Tidak ada jadwal wajib lapor pada tanggal ini.</p>
    `;
}

calendarDetail.innerHTML = isiDetail;
            });

            calendarGrid.appendChild(tanggalCell);
        }
    }

    tombolSebelumnya.addEventListener('click', function () {
        bulanAktif--;

        if (bulanAktif < 0) {
            bulanAktif = 11;
            tahunAktif--;
        }

        tampilkanKalender();
    });

    tombolBerikutnya.addEventListener('click', function () {
        bulanAktif++;

        if (bulanAktif > 11) {
            bulanAktif = 0;
            tahunAktif++;
        }

        tampilkanKalender();
    });

    tampilkanKalender();

});
function escapeHtml(teks) {
    return String(teks ?? '').replace(/[&<>"']/g, function (karakter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[karakter];
    });
}
