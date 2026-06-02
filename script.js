document
  .getElementById("requestForm")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const messageDiv = document.getElementById("messageArea");

    messageDiv.innerHTML = "<p>Mengirim data...</p>";
    messageDiv.className = "";

    try {
      const response = await fetch("submit_request.php", {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      if (result.status === "success") {
        messageDiv.innerHTML = `<p class="success">✅ ${result.message}</p>`;
        document.getElementById("requestForm").reset();
      } else {
        messageDiv.innerHTML = `<p class="error">❌ Gagal: ${result.message}</p>`;
      }
    } catch (error) {
      messageDiv.innerHTML = `<p class="error">Terjadi kesalahan koneksi.</p>`;
    }
  });
