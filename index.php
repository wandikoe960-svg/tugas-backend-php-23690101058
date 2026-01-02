<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portofolio Riswandi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <img src="foto riswandi.jpg" alt="Pas foto Riswandi, latar biru">
    <div>
      <h1>Riswandi</h1>
      <p>Mahasiswa Teknologi Pendidikan — Universitas Muhammadiyah Bone</p>
    </div>
  </header>

  <nav>
    <ul>
      <li><a href="#">Beranda</a></li>
      <li><a href="#">Tentang Saya</a></li>
      <li><a href="#">Keahlian</a></li>
      <li><a href="#">Pendidikan</a></li>
      <li><a href="#">Pengalaman</a></li>
      <li><a href="#">Kontak</a></li>
    </ul>
  </nav>


  <div class="interaktif">
    <button id="btnTema">Ubah ke Dark Mode</button>
    <button id="btnSapa">Sapa Saya</button>
    <p id="greeting"></p>
  </div>

  <section class="form-pesan">
    <h2>Form Pesan</h2>

    <form action="process.php" method="POST">
      <label for="name">Nama:</label><br>
      <input type="text" name="name" id="name" required><br><br>

      <label for="message">Pesan:</label><br>
      <textarea name="message" id="message" rows="5" required></textarea><br><br>

      <button type="submit">Kirim</button>
    </form>
  </section>


  <main>

    <div class="sidebar">
      <section>
        <h2>Tentang Saya</h2>
        <article>
          <p>Saya Riswandi, mahasiswa Universitas Muhammadiyah Bone, program studi Teknologi Pendidikan yang berasal dari Waetuo.</p>
          <p>Lahir di Jaling, 6 Juli 2005. Hobi olahraga, nongkrong dan main game.</p>
        </article>
      </section>

      <aside>
        <h2>Kontak</h2>
        <p>WhatsApp: 085343522402</p>
        <p>Instagram: wndyrswn_laggards</p>
      </aside>
    </div>

    <div class="content">
      <section>
        <h2>Pendidikan</h2>
        <article>
          <ul>
            <li>SDN 42 Waetuo</li>
            <li>SMPN 1 Awangpone</li>
            <li>SMKN 2 Bone</li>
          </ul>
        </article>
      </section>

      <section>
        <h2>Keahlian</h2>
        <article>
          <ul>
            <li>Instalasi dan perakitan komputer</li>
            <li>Microsoft Word, Excel, dan PowerPoint</li>
            <li>Desain Grafis</li>
          </ul>
        </article>
      </section>

      <section>
        <h2>Pengalaman</h2>
        <article>
          <p>Praktek kerja di AIM Komputer dan Macca Komputer.</p>
          <p>Mengikuti pelatihan VSGA Kominfo - Skema Operator Komputer Madya (OKM).</p>
        </article>
      </section>
    </div>
  </main>

  <footer>
    <p>© 2025 Riswandi.</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
