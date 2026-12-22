import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;
const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

export default function Index({ bulan, tahun, rows, can }) {
    const now = new Date();
    const [form, setForm] = useState({
        bulan: String(bulan ?? now.getMonth() + 1),
        tahun: String(tahun ?? now.getFullYear()),
    });
    const [saving, setSaving] = useState(false);

    function generate(event) {
        event.preventDefault();
        router.get('/proses-gaji', { bulan: form.bulan, tahun: form.tahun }, { preserveState: true });
    }

    function save() {
        if (!window.confirm(`Simpan ${rows.length} data gaji ke periode ini?`)) return;
        setSaving(true);
        router.post('/proses-gaji', { bulan, tahun }, { onFinish: () => setSaving(false) });
    }

    return (
        <>
            <Head title="Proses Gaji Bulanan" />
            <div className="p-6">
                <h1 className="mb-4 text-xl font-semibold">Proses Gaji Bulanan</h1>

                <form onSubmit={generate} className="mb-6 flex flex-wrap items-end gap-3 rounded border p-4">
                    <label className="text-sm">Bulan
                        <select className="ml-2 rounded border p-1" value={form.bulan} onChange={e => setForm({ ...form, bulan: e.target.value })}>
                            {BULAN.map((nama, index) => <option key={nama} value={index + 1}>{nama}</option>)}
                        </select>
                    </label>
                    <label className="text-sm">Tahun
                        <input className="ml-2 w-24 rounded border p-1" value={form.tahun} onChange={e => setForm({ ...form, tahun: e.target.value })} />
                    </label>
                    <button type="submit" className="rounded bg-blue-600 px-3 py-1 text-white">Tampilkan Draf</button>
                    {bulan && rows.length > 0 && can.save && (
                        <button type="button" disabled={saving} onClick={save} className="rounded bg-green-600 px-3 py-1 text-white disabled:opacity-50">
                            {saving ? 'Menyimpan...' : 'Simpan Semua Gaji'}
                        </button>
                    )}
                </form>

                {bulan && rows.length === 0 && <p className="text-sm">Tidak ada pegawai yang memenuhi syarat untuk periode ini.</p>}

                {rows.length > 0 && (
                    <div className="overflow-x-auto rounded border">
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b">
                                    <th className="p-3">Pegawai</th>
                                    <th className="p-3">Gaji Pokok</th>
                                    <th className="p-3">Tunjangan</th>
                                    <th className="p-3">Honor</th>
                                    <th className="p-3">Pendapatan</th>
                                    <th className="p-3">Potongan</th>
                                    <th className="p-3">Sisa Gaji</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rows.map(row => (
                                    <tr key={row.no_induk} className="border-b align-top">
                                        <td className="p-3">{row.nama_pegawai}</td>
                                        <td className="p-3">{rupiah(row.gaji_pokok)}</td>
                                        <td className="p-3">
                                            {rupiah(row.total_tunjangan)}
                                            {row.detail_tunjangan.map(item => (
                                                <div key={item.nama} className="text-xs text-gray-600">{item.nama}: {rupiah(item.jumlah)}</div>
                                            ))}
                                        </td>
                                        <td className="p-3">{rupiah(row.total_honor)}</td>
                                        <td className="p-3">{rupiah(row.total_pendapatan)}</td>
                                        <td className="p-3">
                                            {rupiah(row.total_potongan)}
                                            {row.detail_potongan.map(item => (
                                                <div key={item.nama} className="text-xs text-gray-600">{item.nama}: {rupiah(item.jumlah)}</div>
                                            ))}
                                        </td>
                                        <td className="p-3 font-medium">{rupiah(row.sisa_gaji)}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </>
    );
}
