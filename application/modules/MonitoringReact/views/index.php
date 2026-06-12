<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Traffic Cam - React Frontend</title>
    <script src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        const App = () => {
            const [data, setData] = useState([]);
            const [loading, setLoading] = useState(true);
            const [form, setForm] = useState({
                lokasi_cctv: '',
                jumlah_kendaraan: '',
                deskripsi: '',
                waktu_monitoring: new Date().toISOString().slice(0, 16)
            });

            const baseUrl = '<?= base_url(); ?>';

            useEffect(() => {
                fetchData();
            }, []);

            const fetchData = async () => {
                try {
                    const response = await fetch(`${baseUrl}api/monitoring`);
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
                    const response = await fetch(`${baseUrl}api/monitoring`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            ...form,
                            user_id: '<?= $this->session->userdata("user_id"); ?>'
                        })
                    });
                    if (response.ok) {
                        setForm({
                            lokasi_cctv: '',
                            jumlah_kendaraan: '',
                            deskripsi: '',
                            waktu_monitoring: new Date().toISOString().slice(0, 16)
                        });
                        fetchData();
                        alert('Data berhasil ditambahkan!');
                    }
                } catch (error) {
                    console.error('Error submitting data:', error);
                }
            };

            const handleDelete = async (id) => {
                if (!confirm('Yakin ingin menghapus?')) return;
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

            return (
                <div class="container mx-auto p-4">
                    <header class="flex justify-between items-center mb-8 bg-white p-4 rounded shadow">
                        <h1 class="text-2xl font-bold text-blue-600">Smart Traffic Cam (React)</h1>
                        <a href="<?= base_url('dashboard'); ?>" class="text-blue-500 hover:underline">Kembali ke Dashboard PHP</a>
                    </header>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded shadow h-fit">
                            <h2 class="text-xl font-semibold mb-4">Tambah Monitoring</h2>
                            <form onSubmit={handleSubmit} class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium">Lokasi CCTV</label>
                                    <input 
                                        type="text" 
                                        class="w-full border p-2 rounded" 
                                        value={form.lokasi_cctv} 
                                        onChange={e => setForm({...form, lokasi_cctv: e.target.value})}
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Jumlah Kendaraan</label>
                                    <input 
                                        type="number" 
                                        class="w-full border p-2 rounded" 
                                        value={form.jumlah_kendaraan} 
                                        onChange={e => setForm({...form, jumlah_kendaraan: e.target.value})}
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Waktu</label>
                                    <input 
                                        type="datetime-local" 
                                        class="w-full border p-2 rounded" 
                                        value={form.waktu_monitoring} 
                                        onChange={e => setForm({...form, waktu_monitoring: e.target.value})}
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Deskripsi</label>
                                    <textarea 
                                        class="w-full border p-2 rounded" 
                                        value={form.deskripsi} 
                                        onChange={e => setForm({...form, deskripsi: e.target.value})}
                                        required
                                    ></textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Simpan via API</button>
                            </form>
                        </div>

                        <div class="md:col-span-2 bg-white p-6 rounded shadow">
                            <h2 class="text-xl font-semibold mb-4">Data Monitoring (Real-time via API)</h2>
                            {loading ? <p>Loading...</p> : (
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-gray-50">
                                                <th class="p-2 border">Lokasi</th>
                                                <th class="p-2 border">Jumlah</th>
                                                <th class="p-2 border">Status</th>
                                                <th class="p-2 border">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {data.map(item => (
                                                <tr key={item.id}>
                                                    <td class="p-2 border">{item.lokasi_cctv}</td>
                                                    <td class="p-2 border">{item.jumlah_kendaraan}</td>
                                                    <td class="p-2 border">
                                                        <span class={`font-bold ${
                                                            item.status_kemacetan === 'Lancar' ? 'text-green-600' :
                                                            item.status_kemacetan === 'Padat' ? 'text-yellow-600' : 'text-red-600'
                                                        }`}>
                                                            {item.status_kemacetan}
                                                        </span>
                                                    </td>
                                                    <td class="p-2 border">
                                                        <button onClick={() => handleDelete(item.id)} class="text-red-500 hover:underline">Hapus</button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            );
        };

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);
    </script>
</body>
</html>
