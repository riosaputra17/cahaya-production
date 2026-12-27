<template>
    <div class="space-y-5 max-w-4xl">
        <!-- Admin Accounts List -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Akun Login</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Tambah akun baru, edit profil, ubah/reset password, atau hapus akun admin
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreateAccount"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm transition shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Akun
                </button>
            </div>

            <div v-if="loading" class="p-5 space-y-3">
                <div v-for="i in 2" :key="i" class="h-16 rounded-md bg-slate-100 animate-pulse"></div>
            </div>

            <div v-else class="divide-y divide-slate-100">
                <div
                    v-for="account in accounts"
                    :key="account.id"
                    class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition"
                >
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div
                            class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0"
                            :class="account.is_current ? 'bg-gradient-to-br from-red-500 to-amber-500 text-white' : 'bg-slate-200 text-slate-700'"
                        >
                            {{ initialsOf(account.name) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ account.name }}</p>
                                <span
                                    v-if="account.is_current"
                                    class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider"
                                >
                                    Akun Anda
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 truncate">{{ account.email }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Terdaftar {{ formatDate(account.created_at) }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button
                            type="button"
                            @click="openEditAccount(account)"
                            class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-slate-700 transition"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            :disabled="account.is_current || accounts.length <= 1"
                            @click="confirmDeleteAccount(account)"
                            class="px-3.5 py-1.5 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-xs font-bold text-red-600 disabled:opacity-35 disabled:cursor-not-allowed transition"
                            :title="account.is_current ? 'Tidak dapat menghapus akun yang sedang aktif login' : 'Hapus akun'"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add / Edit Account Modal -->
        <BaseModal
            :show="modalOpen"
            :title="editingAccount ? 'Edit Akun & Password' : 'Tambah Akun Login Baru'"
            :subtitle="editingAccount ? 'Kosongkan kolom password jika tidak ingin mengganti password' : 'Akun baru langsung dapat digunakan untuk login'"
            size="md"
            @close="modalOpen = false"
        >
            <form id="accountForm" @submit.prevent="saveAccount" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Lengkap *
                    </label>
                    <input
                        v-model="accountForm.name"
                        type="text"
                        required
                        placeholder="Contoh: Admin Operasional"
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email Login *
                    </label>
                    <input
                        v-model="accountForm.email"
                        type="email"
                        required
                        placeholder="nama@cahayaproduction.com"
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            {{ editingAccount ? "Password Baru (Opsional)" : "Password *" }}
                        </label>
                        <input
                            v-model="accountForm.password"
                            :type="showModalPassword ? 'text' : 'password'"
                            :required="!editingAccount"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Min. 8 karakter"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            {{ editingAccount ? "Ulangi Password Baru" : "Ulangi Password *" }}
                        </label>
                        <input
                            v-model="accountForm.password_confirmation"
                            :type="showModalPassword ? 'text' : 'password'"
                            :required="!editingAccount || !!accountForm.password"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ketik ulang password"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                    <input
                        v-model="showModalPassword"
                        type="checkbox"
                        class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500"
                    />
                    Tampilkan password
                </label>
            </form>

            <template #footer>
                <button
                    type="button"
                    @click="modalOpen = false"
                    class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="accountForm"
                    :disabled="savingAccount"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm disabled:opacity-60"
                >
                    {{ savingAccount ? "Menyimpan..." : editingAccount ? "Simpan Perubahan" : "Buat Akun" }}
                </button>
            </template>
        </BaseModal>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import BaseModal from "../Components/BaseModal.vue";
import { formatDate, extractErrorMessage } from "../utils";

defineProps({
    user: { type: Object, default: () => ({ name: "", email: "" }) },
});

const emit = defineEmits(["toast", "confirm-delete", "user-updated"]);

const loading = ref(true);
const savingAccount = ref(false);
const showModalPassword = ref(false);
const accounts = ref([]);
const modalOpen = ref(false);
const editingAccount = ref(null);

const accountForm = ref({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const initialsOf = (name) => {
    const clean = (name || "A").trim();
    return clean
        .split(/\s+/)
        .slice(0, 2)
        .map((n) => n[0]?.toUpperCase() || "")
        .join("");
};

const fetchAccounts = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/accounts");
        accounts.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat daftar akun admin." });
    } finally {
        loading.value = false;
    }
};

const openCreateAccount = () => {
    editingAccount.value = null;
    showModalPassword.value = false;
    accountForm.value = { name: "", email: "", password: "", password_confirmation: "" };
    modalOpen.value = true;
};

const openEditAccount = (account) => {
    editingAccount.value = account;
    showModalPassword.value = false;
    accountForm.value = {
        name: account.name || "",
        email: account.email || "",
        password: "",
        password_confirmation: "",
    };
    modalOpen.value = true;
};

const saveAccount = async () => {
    try {
        savingAccount.value = true;
        const payload = {
            name: accountForm.value.name,
            email: accountForm.value.email,
        };
        if (accountForm.value.password) {
            payload.password = accountForm.value.password;
            payload.password_confirmation = accountForm.value.password_confirmation;
        }

        const { data } = editingAccount.value
            ? await axios.put(`/admin-api/accounts/${editingAccount.value.id}`, payload)
            : await axios.post("/admin-api/accounts", payload);

        if (editingAccount.value?.is_current) {
            emit("user-updated", { name: data.data.name, email: data.data.email });
        }

        emit("toast", { type: "success", message: data.message });
        modalOpen.value = false;
        await fetchAccounts();
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        savingAccount.value = false;
    }
};

const confirmDeleteAccount = (account) => {
    emit("confirm-delete", {
        title: "Hapus Akun Admin?",
        message: `Akun "${account.name}" (${account.email}) tidak akan bisa login lagi ke panel admin.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/accounts/${account.id}`);
            emit("toast", { type: "success", message: "Akun admin berhasil dihapus." });
            await fetchAccounts();
        },
    });
};

onMounted(fetchAccounts);
</script>
