import React, { useState } from 'react'
import { useNavigate } from 'react-router-dom';
import api from '../api';
import axios from 'axios';

const Register = ()=> {
    const [form,setForm]=useState({
        name:'',
        email: '',
        password: '',
        password_confirmation: "",
});
    const navigate=useNavigate();
    const [errors, setErrors] = useState({});
    const [message, setMessage] = useState('');
    const [loading, setLoading] = useState(false);

    const handelChange=(e)=>{
        setForm({...form,[e.target.name]: e.target.value});
    }

    const handelRegister= async (e)=>{
        e.preventDefault();
        setErrors({});
        setMessage('');
        setLoading(true);

        try{ 
            await axios.get('http://127.0.0.1:8000/sanctum/csrf-cookie',{withCredentials: true})

            const res= await api.post('/register',form);

            localStorage.setItem('token',res.data.token);
            localStorage.setItem('user',JSON.stringify(res.data.user));
            navigate('/login');
            }
        catch (err){
            if(err.response?.status === 422)
            {
                setErrors(err.response.data.errors || {});
            }
            else{
                setMessage('Registration failed.')
            }
        }
        finally{
            setLoading(false);
        }
    }



   return (
        <div className='w-[500px] mx-auto my-6'>
            <h2 className="text-lg font-semibold text-gray-700 capitalize dark:text-white">Register</h2>
            {message && <p className='text-red-500'>{message}</p>}
            <form onSubmit={handelRegister}  className='mt-6'>

                <div>
                    <label>Name:</label><br />
                    <input
                        type="text"
                        value={form.name}
                        name="name"
                        onChange={handelChange}
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                    {
                        errors.name && <div style={{color:'red'}}>{errors.name[0]}</div>
                    }
                </div>

                <div>
                    <label>Email:</label><br />
                    <input
                        type="email"
                        value={form.email}
                        name="email"
                        onChange={handelChange}
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                </div>

                <div>
                    <label>Password:</label><br />
                    <input
                        type="password"
                        value={form.password}
                        name="password"
                        onChange={handelChange}
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                </div>

                <div>
                    <label>Confirm Password:</label><br />
                    <input
                        type="password"
                        value={form.password_confirmation}
                        name="password_confirmation"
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
  {loading ? "Registering..." : "Register"}
</button>

            </form>
        </div>
    );
}

export default Register