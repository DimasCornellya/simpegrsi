import { useState } from 'react';
import { Head } from '@inertiajs/react';

function Field({ label, value }) {
    return (
        <div>
            <div className="text-xs text-gray-500">{label}</div>
            <div className="text-sm">{value || '-'}</div>
        </div>
    );
}

function Tabel({ kolom, baris, kosong }) {
    if (baris.length === 0) return <p className="text-sm text-gray-500">{kosong}</p>;
    return (
        <table className="w-full text-left text-sm">
            <thead><tr className="border-b">{kolom.map(k => <th key={k} className="p-2">{k}</th>)}</tr></thead>
            <tbody>{baris.map((row, index) => <tr key={index} className="border-b">{row.map((cell, i) => <td key={i} className="p-2">{cell ?? '-'}</td>)}</tr>)}</tbody>
        </table>
    );
}

const TABS = ['Data Pribadi', 'Alamat & Kontak', 'Kepegawaian', 'Riwayat Pendidikan', 'Riwayat Diklat', 'Riwayat Pernikahan', 'Riwayat Anak', 'Berkas Pegawai', 'SK Kenaikan'];

export default function Index({ pegawai, exportUrl }) {
    const [tab, setTab] = useState(TABS[0]);

    return (
        <>
            <Head title="Data Diri Pegawai" />
            <main className="mx-auto max-w-5xl p-6">
                <div className="mb-4 flex items-center justify-between">
                    <h1 className="text-xl font-semibold">Data Diri Pegawai</h1>
                    <a className="rounded border px-3 py-1 text-sm" href={exportUrl} target="_blank" rel="noreferrer">Export PDF</a>
                </div>

                <div className="mb-4 flex flex-wrap gap-2" role="tablist">
                    {TABS.map(label => (
                        <button key={label} type="button" role="tab" aria-selected={tab === label}
                            onClick={() => setTab(label)}
                            className={`rounded border px-3 py-1 text-sm ${tab === label ? 'bg-gray-900 text-white' : ''}`}>
                            {label}
                        </button>
                    ))}
                </div>

                <section className="rounded border p-4">
                    {tab === 'Data Pribadi' && (
                        <div className="space-y-4">
                            {pegawai.pasfoto && <img src={pegawai.pasfoto} alt="Foto Karyawan" className="h-28 w-28 rounded object-cover" />}
                            <div className="grid gap-3 md:grid-cols-2">
                                <Field label="Nomor Induk Pegawai" value={pegawai.no_induk} />
                                <Field label="NIK" value={pegawai.nik} />
                                <Field label="Nama Lengkap & Gelar" value={pegawai.nama_lengkap} />
                                <Field label="Kabupaten Lahir" value={pegawai.kab_lahir} />
                                <Field label="Tanggal Lahir" value={pegawai.tgl_lahir} />
                                <Field label="Jenis Kelamin" value={pegawai.jk} />
                                <Field label="Agama" value={pegawai.agama} />
                                <Field label="Status Pernikahan" value={pegawai.status_pernikahan} />
                                <Field label="NPWP" value={pegawai.npwp} />
                            </div>
                        </div>
                    )}

                    {tab === 'Alamat & Kontak' && (
                        <div className="grid gap-3 md:grid-cols-2">
                            <Field label="Alamat" value={pegawai.alamat} />
                            <Field label="Desa/Kelurahan" value={pegawai.desa} />
                            <Field label="Kecamatan" value={pegawai.kecamatan} />
                            <Field label="Kabupaten/Kota" value={pegawai.kabupaten} />
                            <Field label="Provinsi" value={pegawai.provinsi} />
                            <Field label="Kode Pos" value={pegawai.kode_pos} />
                            <Field label="Telepon" value={pegawai.telepon} />
                            <Field label="Email" value={pegawai.email} />
                        </div>
                    )}

                    {tab === 'Kepegawaian' && (
                        <div className="grid gap-3 md:grid-cols-2">
                            <Field label="Profesi" value={pegawai.profesi} />
                            <Field label="Jabatan" value={pegawai.jabatan} />
                            <Field label="Status Pegawai" value={pegawai.status_pegawai} />
                            <Field label="Ruangan" value={pegawai.ruangan} />
                            <Field label="TMT" value={pegawai.tmt} />
                            <Field label="Tanggal Kenaikan Terakhir" value={pegawai.tgl_kenaikan} />
                            <Field label="Jenjang Pendidikan" value={pegawai.jenjang_pendidikan} />
                            <Field label="Pendidikan Terakhir" value={pegawai.pend_terakhir} />
                        </div>
                    )}

                    {tab === 'Riwayat Pendidikan' && (
                        <Tabel kolom={['Jenjang', 'Jurusan', 'Lembaga Pendidikan', 'Tahun Lulus']} kosong="Belum ada riwayat pendidikan."
                            baris={pegawai.riwayat_pendidikan.map(r => [r.jenjang, r.jurusan, r.lembaga, r.tahun_lulus])} />
                    )}

                    {tab === 'Riwayat Diklat' && (
                        <Tabel kolom={['Nama Diklat', 'Penyelenggara', 'Tahun']} kosong="Belum ada riwayat diklat."
                            baris={pegawai.riwayat_diklat.map(r => [r.nama_diklat, r.penyelenggara, r.tahun_diklat])} />
                    )}

                    {tab === 'Riwayat Pernikahan' && (
                        <Tabel kolom={['Nama Lengkap', 'Pekerjaan', 'Tanggal Menikah']} kosong="Belum ada riwayat pernikahan."
                            baris={pegawai.riwayat_pernikahan.map(r => [r.nama_lengkap, r.pekerjaan, r.tgl_menikah])} />
                    )}

                    {tab === 'Riwayat Anak' && (
                        <Tabel kolom={['Nama Anak', 'Jenis Kelamin', 'Tanggal Lahir', 'Status']} kosong="Belum ada data anak."
                            baris={pegawai.riwayat_anak.map(r => [r.nama_anak, r.jk_anak, r.tgl_lahir, r.status])} />
                    )}

                    {tab === 'Berkas Pegawai' && (
                        <Tabel kolom={['Nama Berkas', 'Kategori', 'Masa Berlaku', 'Aksi']} kosong="Tidak ada data berkas."
                            baris={pegawai.berkas.map(b => [b.nama_berkas, b.kategori, b.expired_at, b.url ? <a key={b.id} className="text-blue-600 hover:underline" href={b.url} target="_blank" rel="noreferrer">Unduh</a> : '-'])} />
                    )}

                    {tab === 'SK Kenaikan' && (
                        <Tabel kolom={['Nama SK', 'Tgl. Kenaikan Berikutnya', 'Aksi']} kosong="Tidak ada data SK Kenaikan."
                            baris={pegawai.sk_kenaikan.map(s => [s.nama_berkas, s.tgl_kenaikan_berikutnya, s.url ? <a key={s.id} className="text-blue-600 hover:underline" href={s.url} target="_blank" rel="noreferrer">Unduh</a> : '-'])} />
                    )}
                </section>
            </main>
        </>
    );
}
