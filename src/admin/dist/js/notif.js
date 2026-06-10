const flashData = $(".flash-data").data("flashdata");
const flashDataGagal = $(".flash-data-gagal").data("flashdatagagal");

//notif sukses
if (flashData) {
  Swal.fire("Berhasil!", "Data Berhasil " + flashData, "success");
}

//notif gagal
if (flashDataGagal) {
  Swal.fire("Gagal!", "Data Gagal " + flashData, "error");
}

//tombol hapus
$(".tombol-hapus").on("click", function (e) {
  e.preventDefault();
  const href = $(this).attr("href");

  Swal.fire({
    title: "Apakah kamu yakin?",
    text: "Data akan dihapus permanen!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Hapus!",
    cancelButtonText: "Batal",
  }).then((result) => {
    if (result.value) {
      document.location.href = href;
    }
  });
});
