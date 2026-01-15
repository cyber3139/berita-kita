<?php include 'partials/header.php'; ?>

<main class="container">
  <section class="box-shadow">
    <h2>Kontak Kami</h2>
    <p>Jika Anda memiliki pertanyaan, saran, atau ingin bekerja sama, silakan hubungi kami melalui formulir di bawah ini:</p>

    <form class="contact-form" action="send-message.php" method="post">
      <label for="nama">Nama:</label>
      <input type="text" id="nama" name="nama" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="pesan">Pesan:</label>
      <textarea id="pesan" name="pesan" rows="5" required></textarea>

      <button type="submit">Kirim</button>
    </form>
  </section>
</main>

<?php include 'partials/footer.php'; ?>