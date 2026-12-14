import { Navigate, Route, Routes, useNavigate } from 'react-router-dom';
import { useEffect, useState } from 'react';
import LoginPage from './pages/LoginPage';
import DashboardPage from './pages/DashboardPage';

const getToken = () => localStorage.getItem('admin_token');

function App() {
  const [token, setToken] = useState(getToken());
  const navigate = useNavigate();

  useEffect(() => {
    setToken(getToken());
  }, []);

  const handleLogin = (token) => {
    localStorage.setItem('admin_token', token);
    setToken(token);
    navigate('/dashboard');
  };

  const handleLogout = () => {
    localStorage.removeItem('admin_token');
    setToken(null);
    navigate('/login');
  };

  return (
    <Routes>
      <Route path="/" element={<Navigate to={token ? '/dashboard' : '/login'} replace />} />
      <Route path="/login" element={<LoginPage onLogin={handleLogin} />} />
      <Route path="/dashboard" element={<DashboardPage token={token} onLogout={handleLogout} />} />
      <Route path="*" element={<Navigate to={token ? '/dashboard' : '/login'} replace />} />
    </Routes>
  );
}

export default App;
