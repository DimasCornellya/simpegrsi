import { Head } from '@inertiajs/react';

const money = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;
const date = value => new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });

export default function Riwayat({ title, kind, records }) {
    const amount = kind === 'honor' ? 'total_honor_bruto' : kind === 'insentif' ? 'jumlah_insentif_bruto' : 'jumlah_thr';
    const deduction = kind === 'honor' ? 'total_potongan_honor' : kind === 'insentif' ? 'total_potongan_insentif' : null;
    const net = kind === 'honor' ? 'total_honor_netto' : 'jumlah_insentif_netto';
    const print = kind === 'honor' ? 'slip-honor' : kind === 'insentif' ? 'slip-insentif' : 'slip-thr';
    return <main className="mx-auto max-w-6xl p-6">
        <Head title={title} /><h1 className="mb-5 text-2xl font-bold">{title}</h1>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Periode</th><th className="p-3">Bruto / Jumlah</th>{deduction && <th className="p-3">Potongan</th>}{kind !== 'thr' && <th className="p-3">Diterima</th>}<th className="p-3">Aksi</th></tr></thead>
            <tbody>{records.data.map(record => <tr key={record.id_slip_honor ?? record.id} className="border-b"><td className="p-3">{kind === 'thr' ? record.periode_tahun : date(record.periode)}</td><td className="p-3">{money(record[amount])}</td>{deduction && <td className="p-3">{money(record[deduction])}</td>}{kind !== 'thr' && <td className="p-3">{money(record[net])}</td>}<td className="p-3">{kind !== 'thr' && <details><summary className="cursor-pointer">Detail</summary><ul>{(kind === 'honor' ? record.detail_slip_honor : record.riwayat_potongan_insentif)?.map(item => <li key={item.id}>{item.nama_jenis_honor ?? item.nama_potongan}: {money(item.jumlah_honor ?? item.jumlah_potongan)}</li>)}</ul></details>}<a href={`/${print}/${record.id_slip_honor ?? record.id}/cetak`} target="_blank" rel="noreferrer">Cetak Slip</a></td></tr>)}{records.data.length === 0 && <tr><td className="p-4" colSpan="5">Belum ada riwayat.</td></tr>}</tbody></table></div>
        <nav aria-label="Halaman" className="mt-4 flex gap-2">{records.links.map((link, index) => <a key={index} href={link.url ?? '#'} aria-current={link.active ? 'page' : undefined} aria-disabled={!link.url} className={`rounded border px-3 py-2 ${!link.url ? 'pointer-events-none opacity-50' : ''}`} dangerouslySetInnerHTML={{ __html: link.label }} />)}</nav>
    </main>;
}
