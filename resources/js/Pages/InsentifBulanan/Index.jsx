import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;
const periodeLabel = value => value ? new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }) : '';

export default function Index({ records, filters, employees, can }) {
    const blank = { no_induk: '', periode: '', jumlah_insentif_bruto: '', total_potongan_insentif: '', jumlah_insentif_netto: '' };
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(blank);
    const [nettoManual, setNettoManual] = useState(false);
    const [errors, setErrors] = useState({});
    function reset() { setEditing(null); setForm(blank); setNettoManual(false); setErrors({}); }
    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/insentif/${editing.id}`, form, options) : router.post('/insentif', form, options);
    }
    function amountChanged(field, value) {
        const next = { ...form, [field]: value };
        if (!nettoManual) next.jumlah_insentif_netto = String(Math.max(0, Number(next.jumlah_insentif_bruto || 0) - Number(next.total_potongan_insentif || 0)));
        setForm(next);
    }
    return <main className="mx-auto max-w-6xl p-6">
        <Head title="Insentif Bulanan" /><h1 className="mb-5 text-2xl font-bold">Insentif Bulanan</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-3">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={e => setForm({ ...form, no_induk: e.target.value })} required><option value="">Pilih pegawai</option>{employees.map(e => <option key={e.no_induk} value={e.no_induk}>{e.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Periode<input className="mt-1 block w-full rounded border p-2" type="date" value={form.periode} onChange={e => setForm({ ...form, periode: e.target.value })} required />{errors.periode && <span role="alert">{errors.periode}</span>}</label>
            {['jumlah_insentif_bruto', 'total_potongan_insentif', 'jumlah_insentif_netto'].map((field, i) => <label key={field}>{['Insentif bruto', 'Total potongan', 'Insentif netto'][i]} (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={form[field]} onChange={e => field === 'jumlah_insentif_netto' ? (setNettoManual(true), setForm({ ...form, [field]: e.target.value })) : amountChanged(field, e.target.value)} required />{errors[field] && <span role="alert">{errors[field]}</span>}</label>)}
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <form className="mb-4 flex flex-wrap items-end gap-3" onSubmit={e => { e.preventDefault(); const d = new FormData(e.currentTarget); router.get('/insentif', { no_induk: d.get('no_induk') || undefined, periode: d.get('periode') || undefined, status: d.get('status') || undefined }, { preserveState: true }); }}>
            <label>Filter pegawai<select name="no_induk" defaultValue={filters.no_induk} className="mt-1 block rounded border p-2"><option value="">Semua pegawai</option>{employees.map(e => <option key={e.no_induk} value={e.no_induk}>{e.nama_lengkap}</option>)}</select></label>
            <label>Filter bulan<input name="periode" type="month" defaultValue={filters.periode} className="mt-1 block rounded border p-2" /></label>
            <label>Status<select name="status" defaultValue={filters.status} className="mt-1 block rounded border p-2"><option value="">Semua status</option><option>Draft</option><option>Final</option></select></label><button className="rounded border px-4 py-2">Terapkan</button>
        </form>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">Periode</th><th className="p-3">Bruto</th><th className="p-3">Potongan</th><th className="p-3">Netto</th><th className="p-3">Status</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(r => <tr key={r.id} className="border-b"><td className="p-3">{r.pegawai?.nama_lengkap ?? r.no_induk}</td><td className="p-3">{periodeLabel(r.periode)}</td><td className="p-3">{rupiah(r.jumlah_insentif_bruto)}</td><td className="p-3">{rupiah(r.total_potongan_insentif)}</td><td className="p-3">{rupiah(r.jumlah_insentif_netto)}</td><td className="p-3"><span className="rounded bg-slate-100 px-2 py-1">{r.status}</span></td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(r); setForm({ no_induk: r.no_induk, periode: String(r.periode).slice(0, 10), jumlah_insentif_bruto: String(r.jumlah_insentif_bruto), total_potongan_insentif: String(r.total_potongan_insentif), jumlah_insentif_netto: String(r.jumlah_insentif_netto) }); setNettoManual(true); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus data insentif ini?') && router.delete(`/insentif/${r.id}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="7">Belum ada data insentif.</td></tr>}</tbody></table></div>
    </main>;
}
