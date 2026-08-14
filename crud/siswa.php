<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>CRUD Data Siswa</title>
<style>
  * { box-sizing: border-box; }
  body {
    font-family: Arial, sans-serif;
    background: #ffffff;
    color: #2c3e50;
    margin: 0;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
  }
  .box {
    border: 2px solid #2c3e50;
    border-radius: 8px;
    padding: 25px;
    width: 100%;
    max-width: 800px;
  }
  .login-box { max-width: 320px; text-align: center; }
  h2 {
    margin-top: 0;
    border-bottom: 2px solid #2c3e50;
    padding-bottom: 10px;
  }
  input {
    width: 100%;
    padding: 8px;
    margin: 6px 0;
    border: 1px solid #2c3e50;
    border-radius: 4px;
    font-size: 14px;
    color: #2c3e50;
  }
  button, .btn {
    background: #2c3e50;
    color: #ffffff;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
  }
  button:hover, .btn:hover { background: #1a252f; }
  .form-inline {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }
  .form-inline input { flex: 1; min-width: 120px; }
  table { width: 100%; border-collapse: collapse; }
  th, td {
    border: 1px solid #2c3e50;
    padding: 8px;
    text-align: left;
    font-size: 14px;
  }
  th { background: #2c3e50; color: #ffffff; }
  .pesan { color: #2c3e50; font-weight: bold; font-size: 13px; min-height: 18px; }
  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #2c3e50;
    padding-bottom: 10px;
    margin-bottom: 20px;
  }
  .aksi button { margin-right: 5px; }
  #dashboard { display: none; }
</style>
</head>
<body>

<!-- LOGIN -->
<div class="box login-box" id="loginBox">
  <h2>Login Admin</h2>
  <input type="text" id="username" placeholder="Username">
  <input type="password" id="password" placeholder="Password">
  <button onclick="login()" style="width:100%; margin-top:8px;">Masuk</button>
  <p class="pesan" id="loginMsg"></p>
</div>

<!-- DASHBOARD -->
<div class="box" id="dashboard">
  <div class="header">
    <h2>Data Siswa</h2>
    <button onclick="logout()">Logout</button>
  </div>

  <div class="form-inline">
    <input type="text" id="nisn" placeholder="NISN">
    <input type="text" id="nama" placeholder="Nama Siswa">
    <input type="text" id="kelas" placeholder="Kelas">
    <button id="btnSimpan" onclick="simpanSiswa()">Tambah</button>
  </div>

  <table>
    <thead>
      <tr><th>NISN</th><th>Nama</th><th>Kelas</th><th>Aksi</th></tr>
    </thead>
    <tbody id="tabelSiswa"></tbody>
  </table>
</div>

<script>
  const ADMIN_USER = "admin";
  const ADMIN_PASS = "admin123";

  let siswa = JSON.parse(localStorage.getItem("dataSiswa")) || [];
  let editIndex = null;

  function simpanKeStorage() {
    localStorage.setItem("dataSiswa", JSON.stringify(siswa));
  }

  function login() {
    const u = document.getElementById("username").value.trim();
    const p = document.getElementById("password").value.trim();
    if (u === ADMIN_USER && p === ADMIN_PASS) {
      document.getElementById("loginBox").style.display = "none";
      document.getElementById("dashboard").style.display = "block";
      tampilkanData();
    } else {
      document.getElementById("loginMsg").innerText = "Username atau password salah!";
    }
  }

  function logout() {
    document.getElementById("dashboard").style.display = "none";
    document.getElementById("loginBox").style.display = "block";
    document.getElementById("username").value = "";
    document.getElementById("password").value = "";
    document.getElementById("loginMsg").innerText = "";
    editIndex = null;
  }

  function simpanSiswa() {
    const nisn = document.getElementById("nisn").value.trim();
    const nama = document.getElementById("nama").value.trim();
    const kelas = document.getElementById("kelas").value.trim();

    if (!nisn || !nama || !kelas) {
      alert("Semua kolom wajib diisi!");
      return;
    }

    if (editIndex === null) {
      siswa.push({ nisn, nama, kelas });
    } else {
      siswa[editIndex] = { nisn, nama, kelas };
      editIndex = null;
      document.getElementById("btnSimpan").innerText = "Tambah";
    }

    simpanKeStorage();
    kosongkanForm();
    tampilkanData();
  }

  function editSiswa(index) {
    const s = siswa[index];
    document.getElementById("nisn").value = s.nisn;
    document.getElementById("nama").value = s.nama;
    document.getElementById("kelas").value = s.kelas;
    editIndex = index;
    document.getElementById("btnSimpan").innerText = "Update";
  }

  function hapusSiswa(index) {
    if (confirm("Yakin ingin menghapus data ini?")) {
      siswa.splice(index, 1);
      simpanKeStorage();
      tampilkanData();
    }
  }

  function kosongkanForm() {
    document.getElementById("nisn").value = "";
    document.getElementById("nama").value = "";
    document.getElementById("kelas").value = "";
  }

  function tampilkanData() {
    const tbody = document.getElementById("tabelSiswa");
    tbody.innerHTML = "";

    if (siswa.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Belum ada data siswa</td></tr>';
      return;
    }

    siswa.forEach((s, i) => {
      tbody.innerHTML += `
        <tr>
          <td>${s.nisn}</td>
          <td>${s.nama}</td>
          <td>${s.kelas}</td>
          <td class="aksi">
            <button onclick="editSiswa(${i})">Edit</button>
            <button onclick="hapusSiswa(${i})">Hapus</button>
          </td>
        </tr>`;
    });
  }
</script>
</body>
</html>
