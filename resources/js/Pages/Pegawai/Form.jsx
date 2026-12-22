import { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';

const fields = [
    ['no_induk','NIP','text'],['nik','NIK','text'],['nama_lengkap','Nama Lengkap & Gelar','text'],['kab_lahir','Kabupaten Lahir','text'],['tgl_lahir','Tanggal Lahir','date'],['jk','Jenis Kelamin','select',['Laki-laki','Perempuan'],['L','P']],['agama','Agama','options','agama'],['status_pernikahan','Status Pernikahan','select',['Menikah','Belum Menikah','Janda/Duda'],['M','BM','JD']],
    ['alamat','Alamat','textarea'],['kode_pos','Kode Pos','text'],['telepon','Telepon','tel'],['email','Email','email'],['npwp','NPWP','text'],['id_jenjang_pendidikan','Jenjang Pendidikan','options','jenjang'],['pend_terakhir','Pendidikan Terakhir','text'],['tmt','TMT','date'],['profesi','Profesi','options','profesi'],['id_bidang','Bidang','options','bidang'],['id_jabatan','Jabatan','options','jabatan'],['status_pegawai','Status Pegawai','options','status'],['id_ruangan','Ruangan','options','ruangan'],['tgl_kenaikan','Tanggal Kenaikan','date'],
];
export default function Form({ employee, options }) {
    const defaults = Object.fromEntries(fields.map(([key]) => [key, employee?.[key] ?? '']));
    const [data, setData] = useState({ ...defaults, province: employee?.province ?? '', regency: employee?.regency ?? '', district: employee?.district ?? '', village: employee?.village ?? '', pasfoto: null });
    const [errors, setErrors] = useState({});
    function set(key, value) { setData(current => ({ ...current, [key]: value, ...(key === 'province' ? { regency: '', district: '', village: '' } : {}), ...(key === 'regency' ? { district: '', village: '' } : {}), ...(key === 'district' ? { village: '' } : {}) })); }
    function select(key, label, list) { return <select required aria-label={label} className="rounded border p-2" value={data[key]} onChange={e => set(key, e.target.value)}><option value="">Pilih {label}</option>{list.map(item => <option key={item.id} value={item.id}>{item.nama ?? item.name}</option>)}</select>; }
    function submit(event) { event.preventDefault(); const url = employee ? `/master-data/pegawai/${employee.no_induk}` : '/master-data/pegawai'; router.post(url, employee ? { ...data, _method: 'put' } : data, { forceFormData: true, onError: setErrors, onSuccess: () => router.visit('/master-data/pegawai') }); }
    return <main className="mx-auto max-w-5xl p-8"><Head title={employee ? 'Ubah Pegawai' : 'Tambah Pegawai'} /><h1 className="mb-6 text-2xl font-bold">{employee ? 'Ubah Pegawai' : 'Tambah Pegawai'}</h1><form onSubmit={submit} className="grid gap-4 rounded border p-5 md:grid-cols-2">
        {fields.map(([key, label, type, labels, values]) => <label key={key} className="grid gap-1">{label}{type === 'select' ? <select required value={data[key]} className="rounded border p-2" onChange={e => set(key, e.target.value)}><option value="">Pilih {label}</option>{values.map((value, i) => <option key={value} value={value}>{labels[i]}</option>)}</select> : type === 'options' ? select(key, label, options[labels]) : type === 'textarea' ? <textarea required value={data[key]} className="rounded border p-2" onChange={e => set(key, e.target.value)} /> : <input required={!['tmt','tgl_kenaikan'].includes(key)} type={type} value={data[key]} className="rounded border p-2" onChange={e => set(key, e.target.value)} />}{errors[key] && <span role="alert" className="text-red-700">{errors[key]}</span>}</label>)}
        {employee && <p className="text-sm text-slate-600">NIP menjadi kunci relasi data dan tidak dapat diubah.</p>}
        <label className="grid gap-1">Provinsi{select('province','Provinsi',options.province ?? [])}{errors.province && <span role="alert">{errors.province}</span>}</label>
        <label className="grid gap-1">Kabupaten/Kota{select('regency','Kabupaten/Kota',options.regency.filter(item => String(item.province_id) === String(data.province)))}</label>
        <label className="grid gap-1">Kecamatan{select('district','Kecamatan',options.district.filter(item => String(item.regency_id) === String(data.regency)))}</label>
        <label className="grid gap-1">Desa/Kelurahan{select('village','Desa/Kelurahan',options.village.filter(item => String(item.district_id) === String(data.district)))}</label>
        <label className="grid gap-1">Foto Pegawai<input type="file" accept="image/*" onChange={e => set('pasfoto', e.target.files[0])} />{errors.pasfoto && <span role="alert">{errors.pasfoto}</span>}</label>
        {Object.entries(errors).filter(([key]) => !fields.some(([field]) => field === key) && !['province','pasfoto'].includes(key)).map(([key, error]) => <p key={key} role="alert" className="text-red-700 md:col-span-2">{error}</p>)}
        <div className="flex gap-3 md:col-span-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">Simpan</button><Link className="rounded border px-4 py-2" href="/master-data/pegawai">Batal</Link></div>
    </form></main>;
}
