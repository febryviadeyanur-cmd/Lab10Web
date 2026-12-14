/**
 * Praktikum 12 - Fetch API untuk resource artikel.
 * Dipakai oleh module/artikel/api-demo.php
 *
 * Alur:  loadArtikel() -> GET  | form submit -> POST (tambah) atau PATCH (ubah)
 *        tombol Hapus  -> DELETE
 * Semua teks dari server ditampilkan dengan textContent (bukan innerHTML),
 * jadi data yang berisi karakter HTML tampil sebagai teks dan tidak dieksekusi.
 */
(function () {
    "use strict";

    const app = document.getElementById("artikel-app");
    if (!app) return;

    const API   = app.dataset.api;            // URL endpoint, dibuat PHP (tidak hardcode nama folder)
    const CSRF  = app.dataset.csrf;           // token CSRF untuk request yang mengubah data
    const LOGIN = app.dataset.login === "1";

    const container = document.getElementById("daftar-artikel");
    const form      = document.getElementById("form-artikel");
    const pesan     = document.getElementById("pesan-api");
    const judulForm = document.getElementById("judul-form");
    const btnSimpan = document.getElementById("tombol-simpan");
    const btnBatal  = document.getElementById("tombol-batal");

    let editId = null;                        // null = mode tambah, angka = mode ubah
    const cache = new Map();                  // id -> data artikel (untuk mengisi form ubah)

    /* ---------- helper ---------- */

    function el(tag, props, ...anak) {
        const node = document.createElement(tag);
        Object.assign(node, props || {});
        node.append(...anak);
        return node;
    }

    function tampilPesan(teks, sukses) {
        pesan.textContent = teks;
        pesan.className = "pesan-api " + (sukses ? "ok" : "gagal");
    }

    /**
     * Satu pintu untuk semua request. Selalu cek response.ok sebelum memakai hasilnya.
     * Server selalu mengirim JSON, tapi kalau yang datang bukan JSON (mis. error PHP)
     * kita tetap lempar error yang jelas.
     */
    async function request(method, url, body) {
        const headers = { "Accept": "application/json" };
        const opsi = { method, headers, credentials: "same-origin" };

        if (body !== undefined) {
            headers["Content-Type"] = "application/json";
            opsi.body = JSON.stringify(body);               // objek JS -> teks JSON
        }
        if (method !== "GET") headers["X-CSRF-Token"] = CSRF;

        const response = await fetch(url, opsi);

        let hasil = null;
        try { hasil = await response.json(); }               // teks JSON -> objek JS
        catch (e) { /* body bukan JSON */ }

        if (!response.ok) {
            const err = new Error((hasil && hasil.message) || `HTTP ${response.status}`);
            err.status = response.status;
            err.detail = hasil && hasil.errors;
            throw err;
        }
        if (!hasil || !hasil.success) {
            throw new Error((hasil && hasil.message) || "Respons server tidak valid");
        }
        return hasil;
    }

    function teksError(error) {
        let t = error.message;
        if (error.detail) t += " (" + Object.values(error.detail).join(" ") + ")";
        return t;
    }

    /* ---------- GET: tampilkan daftar ---------- */

    async function loadArtikel() {
        container.textContent = "Memuat data...";                 // loading state
        try {
            const result = await request("GET", API);

            cache.clear();
            container.replaceChildren();

            if (result.data.length === 0) {                       // empty state
                container.textContent = "Belum ada artikel.";
                return;
            }

            result.data.forEach((artikel) => {
                cache.set(artikel.id, artikel);

                const meta = el("p", { className: "meta" },
                    "Kategori: " + (artikel.kategori || "-") + " | ",
                    el("span", { className: "badge " + artikel.status, textContent: artikel.status }),
                    " | Tag: " + (artikel.tag.length ? artikel.tag.join(", ") : "-") +
                    " | " + String(artikel.created_at).slice(0, 10)
                );

                const item = el("article", { className: "artikel-item" },
                    el("h3", { textContent: artikel.judul }),
                    meta,
                    el("p", { textContent: artikel.isi })
                );

                if (LOGIN) {
                    const ubah  = el("button", { type: "button", className: "btn-small", textContent: "Ubah" });
                    const hapus = el("button", { type: "button", className: "btn-small btn-danger", textContent: "Hapus" });
                    ubah.addEventListener("click", () => mulaiUbah(artikel.id));
                    hapus.addEventListener("click", () => hapusArtikel(artikel.id, artikel.judul));
                    item.append(el("p", { className: "aksi" }, ubah, " ", hapus));
                }
                container.appendChild(item);
            });
        } catch (error) {                                          // error state
            container.replaceChildren(
                el("span", { textContent: "Gagal memuat data: " + error.message + " " }),
                Object.assign(el("button", { type: "button", className: "btn-small", textContent: "Coba lagi" }),
                    { onclick: loadArtikel })
            );
            console.error(error);
        }
    }

    /* ---------- POST / PATCH: kirim form ---------- */

    function ambilPayload() {
        return {
            judul: document.getElementById("judul").value.trim(),
            kategori_id: document.getElementById("kategori_id").value || null,
            status: document.getElementById("status").value,
            isi: document.getElementById("isi").value.trim()
        };
    }

    function keModeTambah() {
        editId = null;
        form.reset();
        judulForm.textContent = "Tambah Artikel (tanpa reload)";
        btnSimpan.textContent = "Simpan Artikel";
        btnBatal.hidden = true;
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();                                    // cegah reload halaman
        const payload = ambilPayload();
        const mengubah = editId !== null;

        tampilPesan("Mengirim data...", true);
        btnSimpan.disabled = true;

        try {
            const result = mengubah
                ? await request("PATCH", API + "?id=" + editId, payload)
                : await request("POST", API, payload);

            tampilPesan(result.message, true);
            keModeTambah();
            await loadArtikel();                                   // segarkan daftar tanpa reload
        } catch (error) {
            tampilPesan("Gagal: " + teksError(error), false);
        } finally {
            btnSimpan.disabled = false;
        }
    });

    /* ---------- pengayaan: ubah (PATCH) dan hapus (DELETE) ---------- */

    function mulaiUbah(id) {
        const a = cache.get(id);
        if (!a) return;
        editId = id;
        document.getElementById("judul").value = a.judul;
        document.getElementById("kategori_id").value = a.kategori_id === null ? "" : String(a.kategori_id);
        document.getElementById("status").value = a.status;
        document.getElementById("isi").value = a.isi;
        judulForm.textContent = "Ubah Artikel #" + id;
        btnSimpan.textContent = "Perbarui Artikel";
        btnBatal.hidden = false;
        tampilPesan("", true);
        form.scrollIntoView({ behavior: "smooth" });
    }

    btnBatal.addEventListener("click", () => { keModeTambah(); tampilPesan("", true); });

    async function hapusArtikel(id, judul) {
        if (!confirm('Hapus artikel "' + judul + '"?')) return;
        try {
            const result = await request("DELETE", API + "?id=" + id);
            tampilPesan(result.message, true);
            if (editId === id) keModeTambah();
            await loadArtikel();
        } catch (error) {
            tampilPesan("Gagal: " + teksError(error), false);
        }
    }

    loadArtikel();
})();
