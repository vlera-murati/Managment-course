import React, { useState } from 'react';
import api from '../api';
import { useNavigate } from 'react-router-dom';

const Login = () => {
  const [form, setForm] = useState({
    email: "",
    password: ""
  });
  const [message, setMessage] = useState('');
  const [error, setError] = useState({});
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const handelChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handelLogin = async (e) => {
    e.preventDefault();
    setError({});
    setMessage('');
    setLoading(true);

    try {
      const res = await api.post('/login', form, { withCredentials: true });

      localStorage.setItem('token', res.data.token);
      localStorage.setItem('user', JSON.stringify(res.data.user));

      navigate('/'); 
    } catch (err) {
      console.error(err);
      if (err.response?.status === 422) {
        setError(err.response.data.errors || {});
      } else {
        setMessage('Login failed, try again!');
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className='w-[500px] mx-auto my-6'>
      <h2 className="text-lg font-semibold text-gray-700 capitalize dark:text-white">Login</h2>

      {message && <p className="text-red-500">{message}</p>}

      <form onSubmit={handelLogin} className='mt-6'>
        <div>
          <label>Email:</label><br />
          <input
            type="email"
            name="email"
            value={form.email}
            onChange={handelChange}
            className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
            required
          />
        </div>

        <div>
          <label>Password:</label><br />
          <input
            type="password"
            name="password"
            value={form.password}
            onChange={handelChange}
            className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
            required
          />
        </div>

        <button
          type="submit"
          disabled={loading}
          className="mt-4 w-full px-4 py-2 text-white bg-blue-500 rounded-md hover:bg-blue-600 disabled:opacity-50"
        >
          {loading ? "Logging in..." : "Log in"}
        </button>
      </form>
    </div>
  );
};

export default Login;
