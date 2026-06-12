import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';

const Register = () => {
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        try {
            const response = await fetch('/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, password })
            });
            const result = await response.json();
            if (response.ok && result.status) {
                alert('Registrasi berhasil! Silakan login.');
                navigate('/login');
            } else {
                setError(result.message || 'Registrasi gagal.');
            }
        } catch (err) {
            console.error('Register error:', err);
            setError('Terjadi kesalahan sistem atau koneksi ke server.');
        }
    };

    return (
        <div className="flex justify-center items-center h-screen">
            <div className="bg-white p-[45px] rounded-[16px] shadow-[0_15px_35px_rgba(0,0,0,0.2)] w-full max-w-[420px] text-center">
                <h2 className="font-extrabold text-[#2d3436] mb-[30px] text-[26px]">Registrasi Operator</h2>
                {error && <p className="text-red-500 mb-4 bg-red-50 p-2 rounded text-sm">{error}</p>}
                <form onSubmit={handleSubmit}>
                    <input 
                        type="text" 
                        placeholder="Nama Lengkap" 
                        className="w-full p-[14px] mb-[18px] border-2 border-[#e0e0e0] rounded-[10px] font-semibold focus:outline-none focus:border-[#4a90e2]"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        required 
                    />
                    <input 
                        type="email" 
                        placeholder="Email" 
                        className="w-full p-[14px] mb-[18px] border-2 border-[#e0e0e0] rounded-[10px] font-semibold focus:outline-none focus:border-[#4a90e2]"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required 
                    />
                    <input 
                        type="password" 
                        placeholder="Password (min 6 karakter)" 
                        className="w-full p-[14px] mb-[18px] border-2 border-[#e0e0e0] rounded-[10px] font-semibold focus:outline-none focus:border-[#4a90e2]"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required 
                    />
                    <button type="submit" className="w-full p-[14px] bg-[#4a90e2] text-white border-none rounded-[10px] text-[16px] font-extrabold uppercase shadow-[0_4px_12px_rgba(74,144,226,0.3)] cursor-pointer hover:bg-[#357abd] transition-colors">
                        Daftar
                    </button>
                </form>
                <p className="mt-6 text-sm text-gray-600">
                    <Link to="/login" className="text-[#4a90e2] font-semibold hover:underline">Sudah punya akun? Login</Link>
                </p>
            </div>
        </div>
    );
};

export default Register;
