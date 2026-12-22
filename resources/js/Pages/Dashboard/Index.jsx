import { Head } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

function Panel({ title, children }) {
    return (
        <section className="rounded border p-4">
            <h2 className="mb-2 font-semibold">{title}</h2>
            {children}
        </section>
    );
}

function CountTable({ rows }) {
    if (rows.length === 0) return <p className="text-sm text-gray-500">Belum ada data.</p>;
    return (
        <table className="w-full text-left text-sm">
            <thead><tr className="border-b"><th className="p-2">Nama</th><th className="p-2">Jumlah</th></tr></thead>
            <tbody>{rows.map(row => <tr key={row.nama} className="border-b"><td className="p-2">{row.nama}</td><td className="p-2">{row.jumlah}</td></tr>)}</tbody>
        </table>
    );
}

export default function Index({ user, quote, stats, ruangan, profesi, jenjang, statusPegawai, dokumenKadaluarsa, kenaikanBerkala, pensiun, pendapatan, kinerja, dokumenKepegawaian }) {
    return (
        <>
            <Head title="Dashboard" />
            <main className="mx-auto max-w-6xl space-y-4 p-6">
                <div className="rounded border p-4">
                    <h1 className="text-xl font-semibold">Selamat datang, {user.name}</h1>
                    <p className="mt-1 text-sm italic">{quote}</p>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    <div className="rounded border p-4"><div className="text-sm">Jumlah Pegawai</div><div className="text-2xl font-bold">{stats.pegawai}</div></div>
                    <div className="rounded border p-4"><div className="text-sm">Pegawai Laki-laki</div><div className="text-2xl font-bold">{stats.laki_laki}</div></div>
                    <div className="rounded border p-4"><div className="text-sm">Pegawai Perempuan</div><div className="text-2xl font-bold">{stats.perempuan}</div></div>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    <Panel title="Jumlah Pegawai per Ruangan"><CountTable rows={ruangan} /></Panel>
                    <Panel title="Jumlah Pegawai per Profesi"><CountTable rows={profesi} /></Panel>
                    <Panel title="Jumlah Pegawai per Jenjang Pendidikan"><CountTable rows={jenjang} /></Panel>
                </div>

                <Panel title="Distribusi Pegawai Berdasarkan Status"><CountTable rows={statusPegawai} /></Panel>

                <Panel title="Pegawai Pensiun Tahun Depan">
                    <table className="w-full text-left text-sm">
                        <thead><tr className="border-b"><th className="p-2">Nama</th><th className="p-2">Jabatan</th><th className="p-2">Ruangan</th><th className="p-2">Sisa Masa Kerja</th></tr></thead>
                        <tbody>
                            {pensiun.map(row => <tr key={row.no_induk} className="border-b"><td className="p-2">{row.nama_lengkap}</td><td className="p-2">{row.jabatan ?? '-'}</td><td className="p-2">{row.ruangan ?? '-'}</td><td className="p-2">{row.sisa_masa_kerja}</td></tr>)}
                            {pensiun.length === 0 && <tr><td colSpan="4" className="p-3 text-gray-500">Tidak ada data.</td></tr>}
                        </tbody>
                    </table>
                </Panel>

                <Panel title="Dokumen Kadaluarsa Dalam &lt; 3 Bulan">
                    <table className="w-full text-left text-sm">
                        <thead><tr className="border-b"><th className="p-2">No Induk</th><th className="p-2">Nama</th><th className="p-2">Jabatan</th><th className="p-2">Nama Berkas</th><th className="p-2">Kadaluarsa</th><th className="p-2">Sisa Waktu</th></tr></thead>
                        <tbody>
                            {dokumenKadaluarsa.map((row, index) => <tr key={index} className="border-b"><td className="p-2">{row.no_induk}</td><td className="p-2">{row.nama_lengkap}</td><td className="p-2">{row.jabatan ?? '-'}</td><td className="p-2">{row.nama_berkas}</td><td className="p-2">{row.expired_at}</td><td className="p-2">{row.sisa_waktu}</td></tr>)}
                            {dokumenKadaluarsa.length === 0 && <tr><td colSpan="6" className="p-3 text-gray-500">Tidak ada data.</td></tr>}
                        </tbody>
                    </table>
                </Panel>

                <Panel title="Pegawai Kenaikan Berkala Dalam &lt; 18 Bulan">
                    <table className="w-full text-left text-sm">
                        <thead><tr className="border-b"><th className="p-2">No Induk</th><th className="p-2">Nama</th><th className="p-2">Jabatan</th><th className="p-2">Tanggal Kenaikan</th><th className="p-2">Sisa Waktu</th></tr></thead>
                        <tbody>
                            {kenaikanBerkala.map(row => <tr key={row.no_induk} className="border-b"><td className="p-2">{row.no_induk}</td><td className="p-2">{row.nama_lengkap}</td><td className="p-2">{row.jabatan ?? '-'}</td><td className="p-2">{row.tgl_kenaikan}</td><td className="p-2">{row.sisa_waktu}</td></tr>)}
                            {kenaikanBerkala.length === 0 && <tr><td colSpan="5" className="p-3 text-gray-500">Tidak ada data.</td></tr>}
                        </tbody>
                    </table>
                </Panel>

                <Panel title="Pendapatan 12 Bulan Terakhir">
                    <table className="w-full text-left text-sm">
                        <thead><tr className="border-b"><th className="p-2">Bulan</th><th className="p-2">Gaji</th><th className="p-2">Insentif</th><th className="p-2">Honor</th></tr></thead>
                        <tbody>
                            {pendapatan.map(row => <tr key={row.label} className="border-b"><td className="p-2">{row.label}</td><td className="p-2">{rupiah(row.gaji)}</td><td className="p-2">{rupiah(row.insentif)}</td><td className="p-2">{rupiah(row.honor)}</td></tr>)}
                        </tbody>
                    </table>
                </Panel>

                <Panel title="Penilaian Kinerja 12 Bulan Terakhir">
                    <table className="w-full text-left text-sm">
                        <thead><tr className="border-b"><th className="p-2">Bulan</th><th className="p-2">Nilai Akhir Kinerja</th></tr></thead>
                        <tbody>{kinerja.map(row => <tr key={row.label} className="border-b"><td className="p-2">{row.label}</td><td className="p-2">{Number(row.nilai).toFixed(2)}</td></tr>)}</tbody>
                    </table>
                </Panel>

                <Panel title="Download Dokumen Kepegawaian">
                    <ul className="space-y-1 text-sm">
                        {dokumenKepegawaian.map(doc => <li key={doc.id}><a className="text-blue-600 hover:underline" href={doc.download_url}>{doc.nama_dokumen}</a></li>)}
                        {dokumenKepegawaian.length === 0 && <li className="text-gray-500">Belum ada dokumen.</li>}
                    </ul>
                </Panel>
            </main>
        </>
    );
}
