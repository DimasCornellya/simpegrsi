import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;
const periodeLabel = value => value ? new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }) : '';

export default function Index({ records, filters, employees, jenisHonor, can }) {
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ no_induk: '', id_jenis_honor: '', periode: '', jumlah_honor_bruto: '' });
    const [errors, setErrors] = useState({});
    function reset() { setEditing(null); setForm({ no_induk: '', id_jenis_honor: '', periode: '', jumlah_honor_bruto: '' }); setErrors({}); }
    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/honor/${editing.id}`, form, options) : router.post('/honor', form, options);
    }
    return <main className="mx-auto max-w-5xl p-6">
        <Head title="Honor Bulanan" /><h1 className="mb-5 text-2xl font-bold">Honor Bulanan</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-5">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={e => setForm({ ...form, no_induk: e.target.value })} required><option value="">Pilih pegawai</option>{employees.map(x => <option key={x.no_induk} value={x.no_induk}>{x.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Jenis honor<select className="mt-1 block w-full rounded border p-2" value={form.id_jenis_honor} onChange={e => setForm({ ...form, id_jenis_honor: e.target.value })} required><option value="">Pilih jenis honor</option>{jenisHonor.map(x => <option key={x.id_jenis_honor} value={x.id_jenis_honor}>{x.nama_jenis_honor}</option>)}</select>{errors.id_jenis_honor && <span role="alert">{errors.id_jenis_honor}</span>}</label>
            <label>Periode<input className="mt-1 block w-full rounded border p-2" type="date" value={form.periode} onChange={e => setForm({ ...form, periode: e.target.value })} required />{errors.periode && <span role="alert">{errors.periode}</span>}</label>
            <label>Honor bruto (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={form.jumlah_honor_bruto} onChange={e => setForm({ ...form, jumlah_honor_bruto: e.target.value })} required />{errors.jumlah_honor_bruto && <span role="alert">{errors.jumlah_honor_bruto}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <form className="mb-4 flex flex-wrap items-end gap-3" onSubmit={e => { e.preventDefault(); const d = new FormData(e.currentTarget); router.get('/honor', { no_induk: d.get('no_induk') || undefined, id_jenis_honor: d.get('id_jenis_honor') || undefined, periode: d.get('periode') || undefined }, { preserveState: true }); }}>
            <label>Filter pegawai<select name="no_induk" defaultValue={filters.no_induk ?? ''} className="mt-1 block rounded border p-2"><option value="">Semua pegawai</option>{employees.map(x => <option key={x.no_induk} value={x.no_induk}>{x.nama_lengkap}</option>)}</select></label>
            <label>Filter jenis honor<select name="id_jenis_honor" defaultValue={filters.id_jenis_honor ?? ''} className="mt-1 block rounded border p-2"><option value="">Semua jenis</option>{jenisHonor.map(x => <option key={x.id_jenis_honor} value={x.id_jenis_honor}>{x.nama_jenis_honor}</option>)}</select></label>
            <label>Filter bulan<input name="periode" type="month" defaultValue={filters.periode ?? ''} className="mt-1 block rounded border p-2" /></label><button className="rounded border px-4 py-2">Terapkan</button>
        </form>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">Jenis honor</th><th className="p-3">Periode</th><th className="p-3">Bruto</th><th className="p-3">Status</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(r => <tr key={r.id} className="border-b"><td className="p-3">{r.pegawai?.nama_lengkap ?? r.no_induk}</td><td className="p-3">{r.jenis_honor?.nama_jenis_honor ?? r.jenisHonor?.nama_jenis_honor}</td><td className="p-3">{periodeLabel(r.periode)}</td><td className="p-3">{rupiah(r.jumlah_honor_bruto)}</td><td className="p-3">{r.status}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(r); setForm({ no_induk: r.no_induk, id_jenis_honor: String(r.id_jenis_honor), periode: String(r.periode).slice(0, 10), jumlah_honor_bruto: String(r.jumlah_honor_bruto) }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus data honor ini?') && router.delete(`/honor/${r.id}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="6">Belum ada data honor bulanan.</td></tr>}</tbody></table></div>
    </main>;
}
