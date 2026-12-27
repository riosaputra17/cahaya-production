export function resolveImageUrl(path, fallback = "/img/slide.webp") {
    if (!path) return fallback;
    const str = String(path).trim();
    if (!str) return fallback;
    if (str.startsWith("http://") || str.startsWith("https://") || str.startsWith("/") || str.startsWith("blob:") || str.startsWith("data:")) {
        return str;
    }
    return `/storage/${str}`;
}

export function extractYouTubeId(url) {
    if (!url) return null;
    const str = String(url).trim();
    const match = str.match(
        /(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=|shorts\/))([\w-]{11})/
    );
    return match ? match[1] : null;
}

export function getYouTubeThumbnail(url) {
    const id = extractYouTubeId(url);
    return id ? `https://img.youtube.com/vi/${id}/hqdefault.jpg` : null;
}

export function formatDate(value) {
    if (!value) return "-";
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return String(value);
    return d.toLocaleDateString("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
    });
}

export function formatDateInput(value) {
    if (!value) return "";
    return String(value).slice(0, 10);
}

export function formatRelativeTime(value) {
    if (!value) return "";
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return "";
    const diffSec = Math.floor((Date.now() - d.getTime()) / 1000);
    if (diffSec < 60) return "Baru saja";
    const diffMin = Math.floor(diffSec / 60);
    if (diffMin < 60) return `${diffMin} mnt lalu`;
    const diffHour = Math.floor(diffMin / 60);
    if (diffHour < 24) return `${diffHour} jam lalu`;
    const diffDay = Math.floor(diffHour / 24);
    if (diffDay < 7) return `${diffDay} hari lalu`;
    return formatDate(value);
}

export function formatRupiah(amount) {
    const num = Number(amount) || 0;
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
    }).format(num);
}

export function formatFileSize(bytes) {
    if (!bytes && bytes !== 0) return "";
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(0)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export function extractErrorMessage(error, fallback = "Terjadi kesalahan. Silakan coba lagi.") {
    const data = error?.response?.data;
    if (data?.errors && typeof data.errors === "object") {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey][0]) {
            return data.errors[firstKey][0];
        }
    }
    if (data?.message) return data.message;
    if (error?.response?.status === 419) {
        return "Sesi Anda berakhir. Silakan muat ulang halaman.";
    }
    if (error?.response?.status === 401) {
        return "Silakan login kembali untuk melanjutkan.";
    }
    return fallback;
}
