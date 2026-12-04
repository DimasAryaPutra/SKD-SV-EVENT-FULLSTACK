<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import avatarDefault from '../assets/user.png'
import { authState, logoutAccount } from '../services/auth.js'

const route = useRoute()
const router = useRouter()
const modalKeluar = ref(false)
const menuAkun = ref(false)
const keluarProses = ref(false)

const userAktif = computed(() => authState.user)

function bukaModalKeluar() {
  menuAkun.value = false
  modalKeluar.value = true
}

async function logout() {
  keluarProses.value = true
  try {
    await logoutAccount()
  } finally {
    keluarProses.value = false
    modalKeluar.value = false
    router.push('/')
  }
}

watch(() => route.fullPath, () => {
  menuAkun.value = false
})
</script>

<template>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container-fluid">
            <RouterLink to="/" class="d-flex align-items-center text-decoration-none gap-1">
                <img src="../assets/logoawal.png" alt="Logo" width="70" />
                <div class="row ms-0">
                    <h5 class="primary mb-0 lh-1">SV Event</h5>
                    <p class="mb-0 text-dark">Sekolah Vokasi UNS</p>
                </div>
            </RouterLink>
            <button
                class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2">
                    <li class="nav-item">
                        <RouterLink to="/" class="nav-link px-3" :class="{ 'menu-aktif': route.path === '/' || route.path.includes('event') }" >
                            Event
                        </RouterLink>
                    </li>
                    <li class="nav-item" v-if="!userAktif || userAktif.role === 'peserta'">
                        <RouterLink to="/tiketsaya" class="nav-link px-3" :class="{ 'menu-aktif': route.path.includes('tiket') }">
                            Tiket Saya
                        </RouterLink>
                    </li>
                    <li class="nav-item" v-if="userAktif?.role === 'panitia'">
                        <RouterLink to="/panitia" class="nav-link px-3">
                            Panel Panitia
                        </RouterLink>
                    </li>
                    <li class="nav-item" v-if="userAktif?.role === 'super_admin'">
                        <RouterLink to="/admin" class="nav-link px-3">
                            Panel SuperAdmin
                        </RouterLink>
                    </li>
                </ul>
                <div v-if="userAktif" class="d-flex align-items-center gap-2 position-relative" role="button">
                    <div @click="menuAkun = !menuAkun" class="d-flex align-items-center gap-2 text-decoration-none text-black mb-0">
                        <img :src="avatarDefault" alt="Foto Profil" class="rounded-circle foto-profil border" />
                        <span class="fw-semibold small">{{ userAktif.name }}</span>
                    </div>
                    <div v-if="menuAkun" class="dropdown-akun bg-white rounded-3 shadow border">
                        <div class="d-flex align-items-start justify-content-between p-3 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <img :src="avatarDefault" alt="Foto Profil" class="rounded-circle foto-profil border" />
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">{{ userAktif.name }}</h6>
                                    <span class="text-muted small">{{ userAktif.email }}</span>
                                </div>
                            </div>
                            <button type="button" @click="menuAkun = false" class="btn-close small"></button>
                        </div>
                        <div class="p-2">
                            <RouterLink to="/pengaturanakun" @click="menuAkun = false" class="menu-item-akun d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none ms-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="kotak-ikon-user rounded-3 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-person fs-5"></i>
                                    </div>
                                    <div>
                                        <p class="fw-bold text-dark mb-0 small">Profil &amp; Pengaturan Akun</p>
                                        <span class="text-muted" style="font-size: 12px;">Edit nama, telepon, dan kata sandi</span>
                                    </div>
                                </div>
                                <i class="bi bi-chevron-right text-muted small"></i>
                            </RouterLink>
                        </div>
                        <div class="p-2 border-top mt-2">
                            <button type="button" @click="bukaModalKeluar" class="btn d-flex align-items-center gap-2 text-danger fw-semibold small py-2 ms-2 text-start">
                                <i class="bi bi-box-arrow-right fs-6"></i>
                                <span class="fw-bold">Keluar (Logout)</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div v-else>
                    <RouterLink to="/masuk" class="btn btn-light mx-1" role="button">Masuk</RouterLink>
                    <RouterLink to="/daftar" class="btn btn-warning mx-1" role="button">Daftar</RouterLink>
                </div>
            </div>
        </div>
    </nav>
    <div v-if="modalKeluar" class="modal d-block modal-blur" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="ikon-keluar mx-auto rounded-circle d-flex align-items-center justify-content-center my-4">
                    <i class="bi bi-box-arrow-right text-danger fs-5 ps-1"></i>
                </div>
                <h5 class="text-black d-flex align-items-center justify-content-center">Keluar dari Akun SV Event?</h5>
                <span class="text-center text-muted mb-4">Sesi Anda saat ini akan diakhiri. Anda harus masuk
                    <br>kembali menggunakan email dan kata sandi untuk
                    <br>kembali mengakses website.
                </span>
                <div class="d-flex align-items-center justify-content-center px-4 mb-4 gap-3">
                    <button class="btn btn-light w-50 rounded-3" @click="modalKeluar = false" type="button" :disabled="keluarProses">
                        <span class="text-muted fw-semibold">Batal</span>
                    </button>
                    <button class="btn btn-danger d-flex align-items-center justify-content-center gap-2 w-50 rounded-3" @click="logout" type="button" :disabled="keluarProses">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="fw-semibold">{{ keluarProses ? 'Keluar...' : 'Ya, Keluar' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.btn.btn-warning {
    background-color: rgb(254, 166, 25);
}
h5 {
    color: rgb(0, 0, 95);
}
.nav-link {
    border-radius: 10px;
    font-weight: 500;
    color: #1E293B;
    transition: all 0.25s ease;
}
.nav-link:hover,
.menu-aktif {
    background-color: #E5EEFF !important;
    color: #00236F !important;
}
.btn.btn-light, .btn.btn-warning {
    border-radius: 10px;
    font-weight: 500;
}
.foto-profil {
    width: 40px;
    height: 40px;
    object-fit: cover;
}
.ikon-keluar {
    background-color: #FEF2F2;
    width: 50px;
    height: 50px;
}
.modal-blur {
    background-color: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}
.dropdown-akun {
    position: absolute;
    top: 55px;
    right: -12px;
    width: 320px;
    z-index: 1030;
}
.menu-item-akun:hover {
    background-color: #F8FAFC;
}
</style>
