function validateForm() {
    let isValid = true;
    const jumlahBerita = 3;

    for (let i = 1; i <= jumlahBerita; i++) {
        const judul = document.getElementById('judul_' + i);
        const konten = document.getElementById('konten_' + i);
        const eJ = document.getElementById('error_judul_' + i);
        const eK = document.getElementById('error_konten_' + i);

        // Cek Judul
        if (judul.value.trim() === "") {
            eJ.textContent = "Judul berita tidak boleh kosong.";
            isValid = false;
        } else {
            eJ.textContent = "";
        }

        // Cek Konten
        if (konten.value.trim() === "") {
            eK.textContent = "Konten berita tidak boleh kosong.";
            isValid = false;
        } else {
            eK.textContent = "";
        }
    }
    return isValid;
}
