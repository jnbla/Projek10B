<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data (POST)</title>
    <link rel="stylesheet" href="style/post.css"> 
    </head>
<body>
    <div class="container">
        <h2>Form Input Data Mahasiswa</h2>
        <form id="mahasiswaForm" action="proses_post_sanitasi.php" method="POST">
            
            <div>
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" required maxlength="15">
            </div>
            
            <div>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div>
                <label for="umur">Umur</label>
                <input type="number" id="umur" name="umur" min="17" max="100" required>
            </div>
            
            <div>
                <label for="tempat_lahir">Tempat Lahir</label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" required>
            </div>
            
            <div>
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
            </div>

            <div>
                <label for="no_hp">No HP</label>
                <input type="text" id="no_hp" name="no_hp" required>
            </div>
            
            <div>
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="4" cols="30" required></textarea>
            </div>
            
            <div>
                <label for="kota">Kota</label>
                <select id="kota" name="kota" required>
                    <option value="" disabled selected>Pilih Kota</option>
                    <option value="Semarang">Semarang</option>
                    <option value="Solo">Solo</option>
                    <option value="Salatiga">Salatiga</option>
                    <option value="Kudus">Kudus</option>
                    <option value="Pekalongan">Pekalongan</option>
                    <option value="Brebes">Brebes</option>
                    <option value="Demak">Demak</option>
                </select>
            </div>
            
            <div>
                <label>Jenis Kelamin:</label>
                <div class="radio-group">
                    <label><input type="radio" name="jk" value="Laki-laki" required> Laki-laki</label>
                    <label><input type="radio" name="jk" value="Perempuan"> Perempuan</label>
                </div>
                <input type="hidden" name="jk_valid" required>
            </div>

            <div>
                <label>Status:</label>
                <div class="radio-group">
                    <label><input type="radio" name="status" value="Kawin" required> Kawin</label>
                    <label><input type="radio" name="status" value="Belum Kawin"> Belum Kawin</label>
                </div>
                <input type="hidden" name="status_valid" required>
            </div>
            
            <div>
                <label>Hobi (Pilih minimal satu):</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="hobi[]" value="Membaca" class="hobi-checkbox"> Membaca</label>
                    <label><input type="checkbox" name="hobi[]" value="Olah Raga" class="hobi-checkbox"> Olah Raga</label>
                    <label><input type="checkbox" name="hobi[]" value="Musik" class="hobi-checkbox"> Musik</label>
                    <label><input type="checkbox" name="hobi[]" value="Traveling" class="hobi-checkbox"> Traveling</label>
                </div>
                <input type="hidden" id="hobi_valid" name="hobi_valid" required>
            </div>

            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <input type="submit" value="Kirim Data">
        </form>
    </div>

    <script>
        // Mendapatkan elemen NIM
        const nimInput = document.getElementById('nim');
        
        nimInput.addEventListener('input', function (e) {
            let value = nimInput.value.toUpperCase().replace(/\./g, ''); 
            let formattedValue = '';

            if (value.length > 0) {
                formattedValue += value.substring(0, 3);
            }

            
            if (value.length > 3) {
                formattedValue += '.' + value.substring(3, 7);
            }

            
            if (value.length > 7) {
                formattedValue += '.' + value.substring(7, 12);
            }

            nimInput.value = formattedValue;
        });

        const form = document.getElementById('mahasiswaForm');
        form.addEventListener('submit', function (e) {
            let isValid = true;

            const hobiCheckboxes = document.querySelectorAll('.hobi-checkbox');
            let hobiChecked = false;
            hobiCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    hobiChecked = true;
                }
            });

            if (!hobiChecked) {
                alert('Kolom Hobi: Minimal satu hobi harus dipilih.');
                isValid = false;
                e.preventDefault(); 
            }
            
            if (!isValid) {
                return false;
            }
        });
    </script>
</body>
</html>