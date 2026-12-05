/*
 * Agendain - helper JavaScript bersama.
 * Dipakai oleh fitur AJAX di setiap modul (Fetch API).
 */

/** Mengirim request JSON ke Laravel lengkap dengan token CSRF. */
async function sendJson(url, method, data = {}) {
    const response = await fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(data),
    });

    const result = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(result.message || 'Terjadi kesalahan. Silakan coba lagi.');
    }

    return result;
}

/** Menampilkan notifikasi singkat di pojok kanan bawah. */
function showToast(message, isError = false) {
    let toast = document.getElementById('toast');

    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast';
        toast.className = 'toast';
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.classList.toggle('error', isError);
    toast.classList.add('show');

    clearTimeout(toast.hideTimer);
    toast.hideTimer = setTimeout(() => toast.classList.remove('show'), 3000);
}
