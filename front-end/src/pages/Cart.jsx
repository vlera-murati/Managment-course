import { address } from 'framer-motion/client';
import React ,{useState}from 'react';
import useLocalStorage from 'use-local-storage';
import api from '../api';

function Cart() {
    const [cart, setCart] = useLocalStorage("cart", []);
    
    const[order,setOrder]=useState([]);
      const [token] = useState(() => localStorage.getItem("token") || null);

     const [user] = useState(() => {
        const stored = localStorage.getItem("user");
        return stored ? JSON.parse(stored) : null;
      });

      const total = cart.reduce((s, i) => s + i.qty * i.price, 0).toFixed(2);

      const [form,setForm]=useState({
        user_id:user?.id || null,
        phone : "",
        address: "",
        country: "",
        city: "",
        zip: "",
        notes: ""
      });

    const handelRemove=(e)=>{
        e.preventDefault();

        const itemm=e.target.getAttribute('item-id');

        if(confirm('Are you sure?'))
        {
            setCart([...cart.filter(item=>item.id != itemm)]);
        }
    }

   const handelSubmit = async (e) => {
    e.preventDefault();

    try {
        const res = await api.post('/orders', {
            ...form,
            user_id: user.id,
            products: cart.map(item => item.id),
            total: parseFloat(total) 
        }, {
            headers: {
                Authorization: `Bearer ${token}`,
            },
        });

        if (res.status === 201) {
            setOrder((prev) => [...prev, res.data.order]);

            setForm({
                phone: "",
                address: "",
                country: "",
                city: "",
                zip: "",
                notes: ""
            });

            window.location.href = res.data.paypal_url;
        }
    } catch (err) {
        console.error(err);
        alert("Gabim gjatë krijimit të porosisë.");
    }
};


    const handelChange=(e)=>{
        setForm({...form,[e.target.name]: e.target.value});
    }

    return (
        <div className="p-6">
            <h1 className="text-2xl font-bold mb-4">Shopping Cart</h1>
            <div className="overflow-x-auto">
                <table className="w-full border border-gray-300 shadow-md rounded-lg overflow-hidden">
                    <thead className="bg-gray-100 text-gray-700 uppercase text-sm leading-normal">
                        <tr>
                            <th className="py-3 px-6 text-left">Remove</th>
                            <th className="py-3 px-6 text-left">Name</th>
                            <th className="py-3 px-6 text-center">Quantity</th>
                            <th className="py-3 px-6 text-center">Price</th>
                            <th className="py-3 px-6 text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody className="text-gray-600 text-sm font-light">
                        {cart.length === 0 ? (
                            <tr>
                                <td colSpan="4" className="py-4 px-6 text-center text-gray-500">
                                    Your cart is empty.
                                </td>
                            </tr>
                        ) : (
                            cart.map((item) => (
                                <tr
                                    key={item.id}
                                    className="border-b border-gray-200 hover:bg-gray-50 transition duration-150"
                                >
                                   <td className="py-3 px-6 text-2xls">                     
                                      <button item-id={item.id}   onClick={handelRemove}
                                      className='text-white rounded-xl px-2 py-2 bg-red-600'>Remove</button>
                                      </td>
                                    <td className="py-3 px-6">{item.name}</td>
                                    <td className="py-3 px-6 text-center">{item.qty}</td>
                                    <td className="py-3 px-6 text-center">${item.price.toFixed(2)}</td>
                                    <td className="py-3 px-6 font-medium text-gray-800 text-center">
                                        ${(item.price * item.qty).toFixed(2)}
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                  <tfoot>
                <tr >
                    <td className='border border-gray-300 px-4 py-2 text-right text-3xl' colSpan={5}>
                      {
                            cart.reduce((s,i)=>s+i.qty * i.price,0).toFixed(2)
                        }$
                    </td>
                </tr>
               </tfoot>
                </table>


                {user ? (
                <>
                    <form className='mt-6 w-full mx-auto' onSubmit={handelSubmit}>

                <div>
                    <label>Phone:</label><br />
                    <input
                        type="text"
                        value={form.phone}
                        onChange={handelChange}
                        name="phone"
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                    
                </div>

                <div>
                    <label>Address</label><br />
                    <input
                        type="text"
                        onChange={handelChange}
                        value={form.address}
                        name="address"
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                </div>

                <div>
                    <label>Country</label><br />
                    <input
                        type="text"
                        onChange={handelChange}
                        value={form.country}
                        name="country"
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                </div>

                <div>
                    <label>City</label><br />
                    <input
                        type="text"
                        onChange={handelChange}
                        value={form.city}
                        name="city"
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                </div>

                <div>
                    <label>Zip</label><br />
                    <input
                        type="text"
                        onChange={handelChange}
                        value={form.zip}
                        name="zip"
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                    />
                </div>
                <div>
                    <label>Notes:</label><br />
                    <input
                        type="text"
                        onChange={handelChange}
                        value={form.notes}
                        name="notes"
                        className="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md"
                        required
                    />
                </div>
                <button
                type="submit"
                className="mt-4 w-full px-4 py-2 text-white bg-blue-500 rounded-md hover:bg-blue-600 disabled:opacity-50"
                >
                Dergo te dhenat
                </button>

            </form>
                </>
                ) : (
                <p className='text-2xl'>You must <a href="/login" className="text-blue-600 underline">Login</a> before checkout</p>
                )}

            </div>
        </div>
    );
}

export default Cart;
