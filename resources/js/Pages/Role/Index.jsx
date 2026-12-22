import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ records, permissions, can }) {
    const [editing, setEditing] = useState(null);
    const [name, setName] = useState('');
    const [checked, setChecked] = useState([]);
    const [errors, setErrors] = useState({});
    function reset() { setEditing(null); setName(''); setChecked([]); setErrors({}); }
    function submit(event) { event.preventDefault(); const data = { name, permissions: checked }; const options = { onError: setErrors, onSuccess: reset }; editing ? router.put(`/peran/${editing.id}`, data, options) : router.post('/peran', data, options); }
    return <main className="mx-auto max-w-5xl p-6"><Head title="Peran" /><h1 className="mb-5 text-2xl font-bold">Peran</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4"><label>Nama peran<input className="mt-1 block w-full rounded border p-2" value={name} onChange={e => setName(e.target.value)} required />{errors.name && <span role="alert">{errors.name}</span>}</label>
            {Object.entries(permissions).map(([group, names]) => <fieldset key={group} className="rounded border p-3"><legend>{group}</legend><div className="flex flex-wrap gap-3">{names.map(permission => <label key={permission} className="flex items-center gap-1"><input type="checkbox" checked={checked.includes(permission)} onChange={e => setChecked(e.target.checked ? [...checked, permission] : checked.filter(item => item !== permission))} />{permission}</label>)}</div></fieldset>)}{errors.permissions && <span role="alert">{errors.permissions}</span>}
            <div><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" className="ml-2" onClick={reset}>Batal</button>}</div>
        </form>}
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Nama peran</th><th className="p-3">Izin</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id} className="border-b"><td className="p-3">{record.name}</td><td className="p-3"><span>{record.permissions.length} izin </span>{record.permissions.map(permission => <span key={permission.name} className="mr-1 rounded bg-gray-100 px-2 py-1">{permission.name}</span>)}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setName(record.name); setChecked(record.permissions.map(permission => permission.name)); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus peran ini?') && router.delete(`/peran/${record.id}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="3">Belum ada peran.</td></tr>}</tbody></table></div>
    </main>;
}
