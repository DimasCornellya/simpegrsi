import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;
const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

export default function Index({ bulan, tahun, rows, fetched, error, can }) {
    const now = new Date();
    const [form, setForm] = useState({
        bulan: String(bulan ?? now.getMonth() + 1),
        tahun: String(tahun ?? now.getFullYear()),
    });
    const [items, setItems] = useState(rows);
    const [busy, setBusy] = useState(false);

    function preview(event) {
        event.preventDefault();
        router.get('/sinkronisasi-presensi', { bulan: form.bulan, tahun: form.tahun }, { preserveState: false });
    }

    function setNominal(index, value) {
        setItems(items.map((item, i) => (i === index ? { ...item, nominal_potongan: value } : item)));
    }

    function save() {
        if (!window.confirm(`Simpan potongan keterlambatan ${items.length} pegawai?`)) return;
        setBusy(true);
        router.post('/sinkronisasi-presensi', { bulan, tahun, rows: items }, { onFinish: () => setBusy(false) });
    }

    return (
        <>
            <Head title="Sinkronisasi Presensi" />
            <div className="p-6">
                <h1 className="mb-4 text-xl font-semibold">Sinkronisasi Presensi</h1>

                <form onSubmit={preview} className="mb-6 flex flex-wrap items-end gap-3 rounded border p-4">
                    <label className="text-sm">Bulan
                        <select className="ml-2 rounded border p-1" value={form.bulan} onChange={e => setForm({ ...form, bulan: e.target.value })}>
                            {BULAN.map((nama, index) => <option key={nama} value={index + 1}>{nama}</option>)}
                        </select>
                    </label>
                    <label className="text-sm">Tahun
                        <input className="ml-2 w-24 rounded border p-1" value={form.tahun} onChange={e => setForm({ ...form, tahun: e.target.value })} />
                    </label>
                    <button type="submit" className="rounded bg-blue-600 px-3 py-1 text-white">Tampilkan Pratinjau</button>
                </form>

                {error && <p role="alert" className="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-700">{error}</p>}

                {!fetched && !error && <p className="text-sm text-gray-600">Klik "Tampilkan Pratinjau" untuk menarik data karyawan yang terlambat.</p>}

                {fetched && items.length === 0 && <p className="text-sm">Tidak ada data karyawan yang terlambat untuk periode ini.</p>}

                {items.length > 0 && (
                    <>
                        <p className="mb-3 text-sm text-gray-600">Ditemukan {items.length} karyawan yang terlambat. Nominal dapat disesuaikan sebelum disimpan.</p>
                        <div className="overflow-x-auto rounded border">
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-3">No. Induk</th>
                                        <th className="p-3">Nama Karyawan</th>
                                        <th className="p-3">Nominal Potongan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {items.map((item, index) => (
                                        <tr key={item.no_induk} className="border-b">
                                            <td className="p-3">{item.no_induk}</td>
                                            <td className="p-3">{item.full_name}</td>
                                            <td className="p-3">
                                                <input
                                                    type="number"
                                                    min="0"
                                                    className="w-40 rounded border p-1"
                                                    value={item.nominal_potongan}
                                                    onChange={e => setNominal(index, e.target.value)}
                                                />
                                                <span className="ml-2 text-xs text-gray-500">{rupiah(item.nominal_potongan)}</span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {can.save && (
                            <button type="button" disabled={busy} onClick={save} className="mt-4 rounded bg-green-600 px-3 py-1 text-white disabled:opacity-50">
                                {busy ? 'Menyimpan...' : 'Simpan Potongan Keterlambatan'}
                            </button>
                        )}
                    </>
                )}
            </div>
        </>
    );
}
