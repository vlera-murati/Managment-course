import React, { useEffect, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import api from '../api';

function Dashboard() {
  const [orders, setOrders] = useState([]);
  const [errors, setErrors] = useState([]);
  const [loading, setLoading] = useState(true);

  const location = useLocation();
  const navigate = useNavigate();
  const params = new URLSearchParams(location.search);
  const paymentStatus = params.get('payment');

  const [token] = useState(() => localStorage.getItem("token") || null);
  const [user] = useState(() => {
    const stored = localStorage.getItem("user");
    return stored ? JSON.parse(stored) : null;
  });

  useEffect(() => {
    setLoading(true);

    api.get('/orders', {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
      .then(response => {
        if (response.status === 200) {
          setOrders(response.data);
        }
      })
      .catch(err => {
        if (err.response?.status === 422) {
          setErrors(err.response.data.errors || {});
        } else if (err.response?.status === 401) {
          alert('Unauthorized. Please login again.');
        }
      })
      .finally(() => setLoading(false));

    if (paymentStatus === 'success') {
      localStorage.removeItem('cart');
      setTimeout(() => {
        navigate('/dashboard', { replace: true });
      }, 1000);
    }
  }, [token]);

  if (loading) {
    return (
      <div className="flex justify-center items-center h-48">
        <div className="loader ease-linear rounded-full border-8 border-t-8 border-gray-200 h-16 w-16"></div>
      </div>
    );
  }

  return (
    <div className="container mx-auto my-8 px-4">
      <h2 className="text-2xl font-semibold mb-6 text-gray-800">Your Orders</h2>

      {paymentStatus === 'success' && (
        <div className="mb-4 p-4 bg-green-100 text-green-800 border border-green-400 rounded">
          ✅ Payment completed successfully!
        </div>
      )}

      {orders.length === 0 ? (
        <p className="text-center text-gray-500">You don't have any orders yet.</p>
      ) : (
        <div className="overflow-x-auto shadow-md rounded-lg">
          <table className="min-w-full bg-white">
            <thead className="bg-blue-600 text-white">
              <tr>
                <th className="py-3 px-6 text-left">Order ID</th>
                <th className="py-3 px-6 text-left">Customer Details</th>
                <th className="py-3 px-6 text-left">Notes</th>
              </tr>
            </thead>
            <tbody>
              {orders.map(order => (
                <tr key={order.id} className="border-b hover:bg-gray-100">
                  <td className="py-4 px-6">{order.id}</td>
                  <td className="py-4 px-6">
                    <p><strong>Address:</strong> {order.address}</p>
                    <p><strong>Phone:</strong> {order.phone}</p>
                    <p><strong>Country:</strong> {order.country}</p>
                    <p><strong>City:</strong> {order.city}</p>
                    <p><strong>Zip:</strong> {order.zip}</p>
                  </td>
                  <td className="py-4 px-6 italic text-gray-600">{order.notes || 'No notes'}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      {Object.keys(errors).length > 0 && (
        <div className="mt-4 text-red-600">
          <ul>
            {Object.entries(errors).map(([key, msg]) => (
              <li key={key}>{msg}</li>
            ))}
          </ul>
        </div>
      )}

      <style>{`
        .loader {
          border-top-color: #3498db;
          animation: spinner 1.5s linear infinite;
        }
        @keyframes spinner {
          0% { transform: rotate(0deg);}
          100% { transform: rotate(360deg);}
        }
      `}</style>
    </div>
  );
}

export default Dashboard;
