import { Head } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

export default function Riwayat({ records }) {
    return <main className="mx-auto max-w-6xl p-6">
        <Head title="Riwayat Gaji Saya" />
        <h1 className="mb-5 text-2xl font-bold">Riwayat Gaji Saya</h1>
        <div className="overflow-x-auto rounded border">
            <table className="w-full text-left">
                <thead><tr className="border-b"><th className="p-3">Periode</th><th className="p-3">Nama Pegawai</th><th className="p-3">Gaji Pokok</th><th className="p-3">Total Potongan</th><th className="p-3">Gaji Bersih</th><th className="p-3">Aksi</th></tr></thead>
                <tbody>{records.data.map(record => <tr key={record.id_gaji_bulanan} className="border-b">
                    <td className="p-3">{new Date(`${record.periode}T00:00:00`).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })}</td><td className="p-3">{record.pegawai?.nama_lengkap ?? ''}</td><td className="p-3">{rupiah(record.gaji_pokok)}</td><td className="p-3">{rupiah(record.total_potongan)}</td><td className="p-3">{rupiah(record.sisa_gaji)}</td>
                    <td className="p-3"><details><summary className="cursor-pointer">Detail</summary><ul>{record.detail_potongan?.map(item => <li key={item.id_detail_potongan}>{item.nama_potongan}: {rupiah(item.jumlah_potongan)}</li>)}{record.riwayat_tunjangan?.map(item => <li key={item.id}>{item.nama_tunjangan}: {rupiah(item.jumlah_tunjangan)}</li>)}</ul></details><a className="mt-2 inline-block" href={`/slip-gaji/${record.id_gaji_bulanan}/cetak`} target="_blank" rel="noreferrer">Cetak Slip Gaji</a></td>
                </tr>)}{records.data.length === 0 && <tr><td className="p-4" colSpan="6">Belum ada riwayat gaji.</td></tr>}</tbody>
            </table>
        </div>
        <nav aria-label="Halaman" className="mt-4 flex gap-2">{records.links.map((link, index) => <a key={index} href={link.url ?? '#'} aria-current={link.active ? 'page' : undefined} aria-disabled={!link.url} className={`rounded border px-3 py-2 ${!link.url ? 'pointer-events-none opacity-50' : ''}`} dangerouslySetInnerHTML={{ __html: link.label }} />)}</nav>
    </main>;
}
