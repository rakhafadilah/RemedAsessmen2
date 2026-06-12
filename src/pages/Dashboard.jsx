import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';

const Dashboard = () => {
    const [data, setData] = useState([]);
    const [loading, setLoading] = useState(true);
    const [user, setUser] = useState(null);
    const [form, setForm] = useState({
        id: '',
        lokasi_cctv: '',
        jumlah_kendaraan: '',
        deskripsi: '',
        waktu_monitoring: new Date().toISOString().slice(0, 16)
    });

    const navigate = useNavigate();
    const baseUrl = '/'; 

    useEffect(() => {
        const loggedInUser = localStorage.getItem('user');
        if (!loggedInUser) {
            navigate('/login');
        } else {
            setUser(JSON.parse(loggedInUser));
            fetchData();
        }
    }, []);

    const fetchData = async () => {
        try {
            const loggedInUser = JSON.parse(localStorage.getItem('user'));
            const url = loggedInUser ? `${baseUrl}api/monitoring?user_id=${loggedInUser.id}` : `${baseUrl}api/monitoring`;
            const response = await fetch(url);
            const result = await response.json();
            setData(result.data || []);
            setLoading(false);
        } catch (error) {
            console.error('Error fetching data:', error);
            setLoading(false);
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            const method = form.id ? 'PUT' : 'POST';
            const url = form.id ? `${baseUrl}api/monitoring/${form.id}` : `${baseUrl}api/monitoring`;
            
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    ...form,
                    user_id: user?.id || '1' 
                })
            });

            if (response.ok) {
                resetForm();
                fetchData();
                alert(form.id ? 'Data berhasil diupdate!' : 'Data berhasil ditambahkan!');
            }
        } catch (error) {
            console.error('Error submitting data:', error);
        }
    };

    const handleDelete = async (id) => {
        if (!confirm('Hapus data ini?')) return;
        try {
            const response = await fetch(`${baseUrl}api/monitoring/${id}`, {
                method: 'DELETE'
            });
            if (response.ok) {
                fetchData();
            }
        } catch (error) {
            console.error('Error deleting data:', error);
        }
    };

    const handleEdit = (item) => {
        const formattedDate = item.waktu_monitoring.replace(' ', 'T').slice(0, 16);
        setForm({
            id: item.id,
            lokasi_cctv: item.lokasi_cctv,
            jumlah_kendaraan: item.jumlah_kendaraan,
            deskripsi: item.deskripsi,
            waktu_monitoring: formattedDate
        });
    };

    const resetForm = () => {
        setForm({
            id: '',
            lokasi_cctv: '',
            jumlah_kendaraan: '',
            deskripsi: '',
            waktu_monitoring: new Date().toISOString().slice(0, 16)
        });
    };

    const handleLogout = () => {
        localStorage.removeItem('user');
        navigate('/login');
    };

    const stats = {
        total: data.length,
        lancar: data.filter(i => i.status_kemacetan === 'Lancar').length,
        padat: data.filter(i => i.status_kemacetan === 'Padat').length,
        macet: data.filter(i => i.status_kemacetan === 'Macet').length,
    };

    return (
        <div className="main-wrapper">
            <header className="bg-white px-6 py-5 rounded-xl shadow-lg flex justify-between items-center mb-6">
                <h2 className="text-2xl font-extrabold text-[#2d3436]">
                    Smart Traffic Cam <span className="text-[#007bff] mx-2">|</span> 
                    <span className="font-semibold text-[#636e72] text-lg"> Halo, {user?.username || 'admin'}</span>
                </h2>
                <div>
                    <button onClick={handleLogout} className="bg-[#ff6b6b] text-white px-6 py-2.5 rounded-lg font-extrabold text-sm shadow-md hover:opacity-90 transition-all">LOGOUT</button>
                </div>
            </header>

            <div className="flex gap-5 mb-5">
                <div className="flex-1 bg-[#4dabf7] text-white p-4 rounded-lg text-center shadow-md">
                    <h4 className="opacity-90 font-medium">Total Monitoring</h4>
                    <p className="text-3xl font-bold">{stats.total}</p>
                </div>
                <div className="flex-1 bg-[#51cf66] text-white p-4 rounded-lg text-center shadow-md">
                    <h4 className="opacity-90 font-medium">Lancar</h4>
                    <p className="text-3xl font-bold">{stats.lancar}</p>
                </div>
                <div className="flex-1 bg-[#fcc419] text-white p-4 rounded-lg text-center shadow-md">
                    <h4 className="opacity-90 font-medium">Padat</h4>
                    <p className="text-3xl font-bold">{stats.padat}</p>
                </div>
                <div className="flex-1 bg-[#ff6b6b] text-white p-4 rounded-lg text-center shadow-md">
                    <h4 className="opacity-90 font-medium">Macet</h4>
                    <p className="text-3xl font-bold">{stats.macet}</p>
                </div>
            </div>

            <div className="flex flex-wrap lg:flex-nowrap gap-5">
                <div className="w-full lg:w-80 bg-white p-6 rounded-xl shadow-lg h-fit">
                    <h3 className="text-xl font-extrabold text-[#2d3436] mb-5 border-l-[5px] border-[#007bff] pl-4">
                        {form.id ? 'Edit Monitoring' : 'Tambah Monitoring'}
                    </h3>
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div>
                            <label className="block font-bold text-[#4b4b4b] mb-2">Lokasi CCTV:</label>
                            <input 
                                type="text" 
                                className="w-full p-3 border-2 border-[#e0e0e0] rounded-lg font-semibold focus:outline-none focus:border-[#007bff]"
                                placeholder="Contoh: Perempatan Pasteur"
                                value={form.lokasi_cctv} 
                                onChange={e => setForm({...form, lokasi_cctv: e.target.value})}
                                required 
                            />
                        </div>
                        <div>
                            <label className="block font-bold text-[#4b4b4b] mb-2">Waktu Monitoring:</label>
                            <input 
                                type="datetime-local" 
                                className="w-full p-3 border-2 border-[#e0e0e0] rounded-lg font-semibold focus:outline-none focus:border-[#007bff]"
                                value={form.waktu_monitoring} 
                                onChange={e => setForm({...form, waktu_monitoring: e.target.value})}
                                required 
                            />
                        </div>
                        <div>
                            <label className="block font-bold text-[#4b4b4b] mb-2">Jumlah Kendaraan:</label>
                            <input 
                                type="number" 
                                className="w-full p-3 border-2 border-[#e0e0e0] rounded-lg font-semibold focus:outline-none focus:border-[#007bff]"
                                placeholder="0"
                                value={form.jumlah_kendaraan} 
                                onChange={e => setForm({...form, jumlah_kendaraan: e.target.value})}
                                required 
                            />
                        </div>
                        <div>
                            <label className="block font-bold text-[#4b4b4b] mb-2">Deskripsi:</label>
                            <textarea 
                                className="w-full p-3 border-2 border-[#e0e0e0] rounded-lg font-semibold min-h-[100px] focus:outline-none focus:border-[#007bff]"
                                placeholder="Tuliskan detail kondisi lalu lintas..."
                                value={form.deskripsi} 
                                onChange={e => setForm({...form, deskripsi: e.target.value})}
                                required
                            ></textarea>
                        </div>
                        <div className="flex gap-4">
                            <button type="submit" className="flex-grow bg-[#007bff] text-white p-3.5 rounded-lg font-extrabold text-lg shadow-md hover:bg-[#0056b3] transition-colors">
                                {form.id ? 'Update Data' : 'Simpan Data'}
                            </button>
                            {form.id && (
                                <button type="button" onClick={resetForm} className="px-4 border-2 border-[#e0e0e0] rounded-lg font-bold text-[#666]">
                                    Batal
                                </button>
                            )}
                        </div>
                    </form>
                </div>

                <div className="flex-grow bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
                    <h3 className="text-xl font-extrabold text-[#2d3436] mb-5 border-l-[5px] border-[#007bff] pl-4">
                        Data Monitoring Anda
                    </h3>
                    <table className="w-full border-separate border-spacing-0">
                        <thead>
                            <tr className="bg-[#f8f9fa] uppercase text-[12px] font-extrabold text-[#4b4b4b]">
                                <th className="p-4 border-b-2 text-left rounded-tl-lg">Lokasi CCTV</th>
                                <th className="p-4 border-b-2 text-left">Waktu Monitoring</th>
                                <th className="p-4 border-b-2 text-left">Jumlah</th>
                                <th className="p-4 border-b-2 text-left">Status</th>
                                <th className="p-4 border-b-2 text-left">Deskripsi</th>
                                <th className="p-4 border-b-2 text-left">Foto</th>
                                <th className="p-4 border-b-2 text-center rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr><td colSpan="7" className="p-8 text-center text-gray-500">Loading data...</td></tr>
                            ) : data.length === 0 ? (
                                <tr><td colSpan="7" className="p-8 text-center text-gray-500 font-semibold">Belum ada data monitoring terdeteksi.</td></tr>
                            ) : data.map(item => (
                                <tr key={item.id} className="hover:bg-gray-50 transition-colors">
                                    <td className="p-4 border-b border-[#f1f1f1] font-bold text-[#2d3436]">{item.lokasi_cctv}</td>
                                    <td className="p-4 border-b border-[#f1f1f1] text-[#636e72] font-semibold text-sm">
                                        {item.waktu_monitoring}
                                    </td>
                                    <td className="p-4 border-b border-[#f1f1f1] font-extrabold text-[#2d3436]">{item.jumlah_kendaraan}</td>
                                    <td className="p-4 border-b border-[#f1f1f1]">
                                        <span className={`px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider text-white ${
                                            item.status_kemacetan === 'Lancar' ? 'bg-[#51cf66]' :
                                            item.status_kemacetan === 'Padat' ? 'bg-[#fcc419]' : 'bg-[#ff6b6b]'
                                        }`}>
                                            {item.status_kemacetan}
                                        </span>
                                    </td>
                                    <td className="p-4 border-b border-[#f1f1f1] text-[#636e72] text-sm font-medium max-w-[150px] truncate">
                                        {item.deskripsi}
                                    </td>
                                    <td className="p-4 border-b border-[#f1f1f1]">
                                        {item.foto_bukti ? (
                                            <div className="w-20 h-15 overflow-hidden rounded-md border-2 border-gray-100 shadow-sm">
                                                <img 
                                                    src={`http://localhost/smarttrafic_cam/assets/uploads/${item.foto_bukti}`} 
                                                    className="w-full h-full object-cover"
                                                    alt="Bukti"
                                                />
                                            </div>
                                        ) : <span className="text-gray-300">-</span>}
                                    </td>
                                    <td className="p-4 border-b border-[#f1f1f1]">
                                        <div className="flex gap-2 justify-center">
                                            <button 
                                                onClick={() => handleEdit(item)} 
                                                className="bg-[#51cf66] text-white px-4 py-2 rounded-md text-[11px] font-extrabold shadow-sm hover:opacity-90 transition-all"
                                            >Edit</button>
                                            <button 
                                                onClick={() => handleDelete(item.id)} 
                                                className="bg-[#ff6b6b] text-white px-4 py-2 rounded-md text-[11px] font-extrabold shadow-sm hover:opacity-90 transition-all"
                                            >Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default Dashboard;
