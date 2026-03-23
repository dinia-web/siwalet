const togglePassword = document.getElementById("togglePassword");

if (togglePassword) {
    togglePassword.addEventListener("click", function() {
        let passwordField = document.getElementById("password");
        let icon = this;

        if (passwordField.type === "password") {
            passwordField.type = "text";
            icon.classList.replace("fa-eye-slash","fa-eye");
        } else {
            passwordField.type = "password";
            icon.classList.replace("fa-eye","fa-eye-slash");
        }
    });
}
function openForgotPasswordModal() {
    const modal = document.getElementById("forgotPasswordModal");
    if (modal) modal.style.display = "flex";
}

function closeForgotPasswordModal() {
    const modal = document.getElementById("forgotPasswordModal");
    if (modal) modal.style.display = "none";
}

window.addEventListener("click", function(event) {
    const modal = document.getElementById("forgotPasswordModal");
    if (event.target === modal) {
        closeForgotPasswordModal();
    }
});

// Auto buka jika ada error/success
document.addEventListener("DOMContentLoaded", function() {

    // Tutup loading jika ada
    if (typeof Swal !== "undefined") {
        Swal.close();
    }

    if (typeof Swal !== "undefined" && window.appConfig) {

        if (window.appConfig.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: window.appConfig.success,
                timer: 2000,
                showConfirmButton: false
            });
        }

        if (window.appConfig.error) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: window.appConfig.error
            });
        }

        if (window.appConfig.errors && window.appConfig.errors.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: window.appConfig.errors.join("<br>")
            });
        }
    }

});

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');

    if (sidebar) {
        sidebar.classList.toggle('active');
    }

    if (mainContent) {
        mainContent.classList.toggle('shifted');
    }

    const overlay = document.getElementById('sidebarOverlay');

    if (window.innerWidth <= 768) {
        document.body.classList.toggle('sidebar-open');
        if (overlay) overlay.classList.toggle('active');
    }
}


const profilePic = document.getElementById("navProfilePic");
const logoutMenu = document.getElementById("logoutMenu");

if (profilePic && logoutMenu) {
    profilePic.addEventListener("click", function (event) {
        event.stopPropagation();
        logoutMenu.style.display =
            logoutMenu.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function () {
        logoutMenu.style.display = "none";
    });
}

function toggleSubmenu() {
    const submenu = document.getElementById("submenu-manajemen");
    const menu = document.querySelector(".menu-item");

    submenu.classList.toggle("show");
    menu.classList.toggle("active");
}


function openmodal(id){
    document.getElementById(id).style.display = 'flex';
}

function closemodal(){
    document.querySelectorAll('.modal').forEach(modal => {
        modal.style.display = 'none';
    });
}

function showTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));

    document.getElementById(tabId).classList.add('active');
    event.target.classList.add('active');

    const title = document.getElementById('pengaturan-title');

    if (tabId === 'profil') {
        title.innerText = 'Pengaturan - Informasi Akun';
    } else {
        title.innerText = 'Pengaturan - Setup Aplikasi';
    }
}
document.addEventListener("DOMContentLoaded", function() {
    const input = document.getElementById("inputFoto");
    const preview = document.getElementById("previewFoto");

    if (input && preview) {
        input.addEventListener("change", function() {
            const file = this.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function() {

    if (typeof Swal !== "undefined" && window.appConfig) {

        // SUCCESS
        if (window.appConfig.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: window.appConfig.success,
                timer: 2000,
                showConfirmButton: false
            });
        }

        // ERROR (custom)
        if (window.appConfig.error) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: window.appConfig.error
            });
        }

        // VALIDATION ERRORS
        if (window.appConfig.errors && window.appConfig.errors.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: window.appConfig.errors.join("<br>")
            });
        }
    }

});
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".modal form").forEach(form => {

        form.addEventListener("submit", function () {

            if (typeof Swal !== "undefined") {
                Swal.fire({
                    title: "Memproses...",
                    text: "Mohon tunggu",
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }

            form.querySelectorAll("button[type='submit']").forEach(btn => {
                btn.disabled = true;
            });

        });

    });

});
// ============================
// MODAL SISWA
// ============================

// Buka Modal Tambah
function openModalSiswa() {
    const modal = document.getElementById("modalSiswa");
    if (modal) modal.style.display = "flex";
}

// Tutup Modal Tambah
function closeModalSiswa() {
    const modal = document.getElementById("modalSiswa");
    if (modal) modal.style.display = "none";
}

// Buka Modal Edit
function openEditModalSiswa(nis, nama, kelas) {
    const modal = document.getElementById("modalEditSiswa");
    const inputNis = document.getElementById("editNis");
    const inputNama = document.getElementById("editNama");
    const inputKelas = document.getElementById("editKelas");
    const form = document.getElementById("formEdit");

    if (modal && inputNis && inputNama && inputKelas && form) {
        modal.style.display = "flex";
        inputNis.value = nis;
        inputNama.value = nama;
        inputKelas.value = kelas;

        form.action = "/siswa/" + nis;
    }
}

// Tutup Modal Edit
function closeEditModalSiswa() {
    const modal = document.getElementById("modalEditSiswa");
    if (modal) modal.style.display = "none";
}

// ===============================
// USER MANAGEMENT
// ===============================

// Buka Modal Tambah User
function openModalUser() {
    const modal = document.getElementById("modalUser");
    if (modal) modal.style.display = "flex";
}

// Tutup Modal Tambah User
function closeModalUser() {
    const modal = document.getElementById("modalUser");
    if (modal) modal.style.display = "none";
}

// Buka Modal Edit User
function openEditModalUser(id, username, email, role){
    document.getElementById("editUsername").value = username;
    document.getElementById("editEmail").value = email;
    document.getElementById("editRole").value = role;

    // Set action form edit
    document.getElementById("formEditUser").action = "/users/" + id;

    // Tampilkan modal
    document.getElementById("modalEditUser").style.display = "flex";
}

// Tutup Modal Edit User
function closeEditModalUser() {
    const modal = document.getElementById("modalEditUser");
    if (modal) modal.style.display = "none";
}

// ===============================
// FORM TAMBAH USER
// ===============================
document.addEventListener("DOMContentLoaded", function(){
    const form = document.getElementById("formTambahUser");

    if(form){
        form.addEventListener("submit", function(e){
            e.preventDefault();

            const formData = new FormData(form);

            fetch("/users", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    "Accept": "application/json"
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const errorDiv = document.getElementById("errorMessage");
                const errorText = document.getElementById("errorText");

                if(data.status === false){
                    errorDiv.style.display = "block";
                    errorText.innerHTML = "";

                    Object.values(data.errors).forEach(err => {
                        errorText.innerHTML += "• " + err[0] + "<br>";
                    });
                } else {
                    errorDiv.style.display = "none";
                    form.reset();
                    closeModalUser();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                }
            })
            .catch(err => console.log("Fetch Error:", err));
        });
    }
});

function changeLimit(limit){
    let url = new URL(window.location.href);
    
    url.searchParams.set('limit', limit); // set jumlah data
    url.searchParams.set('page', 1); // reset ke page 1
    
    window.location.href = url.toString();
}

function toggleSubmenuPerizinan() {
    document.getElementById('submenu-perizinan').classList.toggle('show');
}

function toggleSubmenuPengajuan() {
    document.getElementById('submenu-pengajuan').classList.toggle('show');
}
function toggleSubmenuDispen() {
    document.getElementById("submenu-dispen").classList.toggle("show");
}



document.addEventListener("DOMContentLoaded", function(){

    if (!('serviceWorker' in navigator)) return;

    navigator.serviceWorker.ready.then(function(registration){

        Notification.requestPermission().then(function(permission){

            if(permission !== "granted") return;

            registration.pushManager.getSubscription().then(function(existing){

                if(existing){
                    console.log("Sudah subscribe");
                    return;
                }

                registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: window.vapidPublicKey
                })
                .then(function(subscription){

                    fetch("/subscribe",{
                        method:"POST",
                        headers:{
                            "Content-Type":"application/json",
                            "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content
                        },
                        body:JSON.stringify(subscription)
                    });

                });

            });

        });

    });

});


// ============================
// MODAL GURU
// ============================
function openModalGuru() {
    const modal = document.getElementById("modalGuru");
    if (modal) modal.style.display = "flex";
}

function closeModalGuru() {
    const modal = document.getElementById("modalGuru");
    if (modal) modal.style.display = "none";
}

function closeEditModalGuru() {
    const modal = document.getElementById("modalEditGuru");
    if (modal) modal.style.display = "none";
}

function openEditModalGuru(id, nama, nip, roles){
    const modal = document.getElementById('modalEditGuru');

    if (modal) modal.style.display = 'flex';

    document.getElementById('editNamaGuru').value = nama;
    document.getElementById('editNip').value = nip ?? '';

    document.getElementById('rolePengajar').checked = false;
    document.getElementById('roleWali').checked = false;
    document.getElementById('rolePiket').checked = false;

    if (roles && roles.includes('pengajar')){
        document.getElementById('rolePengajar').checked = true;
    }
    if (roles && roles.includes('walikelas')){
        document.getElementById('roleWali').checked = true;
    }
    if (roles && roles.includes('piket')){
        document.getElementById('rolePiket').checked = true;
    }

    document.getElementById('formEdit').action = '/guru/' + id;
}

roleSelect.addEventListener('change', function(){
    const nisInput = document.querySelector("input[name='nis']");
    const guruSelect = document.querySelector("select[name='guru_id']");

    if(this.value === 'siswa'){
        nisField.style.display = 'block';
        guruSelectBox.style.display = 'none';

        nisInput.disabled = false;
        guruSelect.disabled = true;

    } else if(this.value === 'guru'){
        guruSelectBox.style.display = 'block';
        nisField.style.display = 'none';

        guruSelect.disabled = false;
        nisInput.disabled = true;

    } else {
        nisField.style.display = 'none';
        guruSelectBox.style.display = 'none';

        nisInput.disabled = true;
        guruSelect.disabled = true;
    }
});

Notification.requestPermission()
.then(function(permission){

    if(permission !== "granted") {
        console.log("Notifikasi ditolak");
        return;
    }

    // lanjut subscribe
})
.catch(function(error){
    console.log("Error notif:", error);
});

