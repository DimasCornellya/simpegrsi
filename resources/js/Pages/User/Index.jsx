import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ records, employees, roles, can }) {
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ name: '', email: '', password: '', no_induk: '', role: '' });
    const [errors, setErrors] = useState({});
    function reset() { setEditing(null); setForm({ name: '', email: '', password: '', no_induk: '', role: '' }); setErrors({}); }
    function submit(event) { event.preventDefault(); const options = { onError: setErrors, onSuccess: reset }; editing ? router.put(`/pengguna/${editing.id}`, form, options) : router.post('/pengguna', form, options); }
    return <main className="mx-auto max-w-5xl p-6"><Head title="Pengguna" /><h1 className="mb-5 text-2xl font-bold">Pengguna</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-3">
            {['name', 'email'].map(field => <label key={field}>{field === 'name' ? 'Nama' : 'Email'}<input className="mt-1 block w-full rounded border p-2" type={field === 'email' ? 'email' : 'text'} value={form[field]} onChange={e => setForm({ ...form, [field]: e.target.value })} required />{errors[field] && <span role="alert">{errors[field]}</span>}</label>)}
            <label>Password<input className="mt-1 block w-full rounded border p-2" type="password" placeholder={editing ? 'kosongkan bila tidak diubah' : ''} value={form.password} onChange={e => setForm({ ...form, password: e.target.value })} required={!editing} />{errors.password && <span role="alert">{errors.password}</span>}</label>
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={e => setForm({ ...form, no_induk: e.target.value })} required><option value="">Pilih pegawai</option>{employees.map(e => <option key={e.no_induk} value={e.no_induk}>{e.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Peran<select className="mt-1 block w-full rounded border p-2" value={form.role} onChange={e => setForm({ ...form, role: e.target.value })} required><option value="">Pilih peran</option>{roles.map(role => <option key={role}>{role}</option>)}</select>{errors.role && <span role="alert">{errors.role}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Nama</th><th className="p-3">Email</th><th className="p-3">Pegawai</th><th className="p-3">Peran</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id} className="border-b"><td className="p-3">{record.name}</td><td className="p-3">{record.email}</td><td className="p-3">{record.pegawai?.nama_lengkap ?? record.no_induk}</td><td className="p-3">{record.roles.map(role => <span key={role.name} className="mr-1 rounded bg-gray-100 px-2 py-1">{role.name}</span>)}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { const role = record.roles[0]?.name ?? ''; setEditing(record); setForm({ name: record.name, email: record.email, password: '', no_induk: record.no_induk, role }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus pengguna ini?') && router.delete(`/pengguna/${record.id}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="5">Belum ada pengguna.</td></tr>}</tbody></table></div>
    </main>;
}
