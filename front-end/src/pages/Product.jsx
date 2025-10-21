import React, { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import useLocalStorage from "use-local-storage";
import api from "../api"; 

function Product() {
  const { id } = useParams();
  const [product, setProduct] = useState(null);
  const [review, setReview] = useState([]);
  const [error, setError] = useState("");
  const [qty, setQty] = useState(1);

  const [rawCart, setCart] = useLocalStorage("cart", []);
  const cart = Array.isArray(rawCart) ? rawCart : [];

  const [user] = useState(() => {
    const stored = localStorage.getItem("user");
    return stored ? JSON.parse(stored) : null;
  });

  const [token] = useState(() => localStorage.getItem("token") || null);

  const [form, setForm] = useState({
    review: "",
    rating: 1,
    user_id: user?.id || null,
  });

  useEffect(() => {
    api
      .get(`/products/${id}`)
      .then((res) => {
        setProduct(res.data.product);
        setReview(res.data.review);
      })
      .catch((err) => {
        console.error(err);
        setError("Something went wrong while loading the product.");
      });
  }, [id]);

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleReview = async (e) => {
    e.preventDefault();

    if (!user || !token) {
      alert("You must be logged in to leave a review.");
      return;
    }

    try {
      const res = await api.post(
        "/review",
        {
          ...form,
          product_id: product.id,
          user_id: user.id,
        },
        {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      );

      if (res.status === 200 || res.status === 201) {
        setReview((prev) => [...prev, res.data]);
        setForm({ ...form, review: "", rating: 1 });
      }
    } catch (err) {
      console.error(err);
      alert("Failed to submit review.");
    }
  };

  const handelCart = (e) => {
    e.preventDefault();

    if (!product) return;

    console.log("Current cart before adding:", cart);
    console.log("Qty selected:", qty);

    const existingItem = cart.find((item) => item.id === product.id);

    if (existingItem) {
      const updatedCart = cart.map((item) =>
        item.id === product.id
          ? { ...item, qty: parseInt(item.qty) + parseInt(qty) }
          : item
      );
      setCart(updatedCart);
    } else {
      setCart([...cart, { ...product, qty: parseInt(qty) }]);
    }

    alert(`${product.name} added to cart successfully.`);
  };

  if (error) {
    return <p className="text-red-600">{error}</p>;
  }

  if (!product) {
    return <p>Loading...</p>;
  }

  return (
    <div className="max-w-7xl mx-auto p-8">
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div className="lg:col-span-2 space-y-6 animate-slide-left">
          <div className="overflow-hidden rounded-3xl shadow-2xl hover:scale-105 transition">
            <img
              src={`http://127.0.0.1:8000/fotot/${product.image}`}
              alt={product.name}
              className="w-full h-[500px] object-cover hover:scale-110 transition-transform duration-500"
            />
          </div>

          <h1 className="text-4xl font-bold">{product.name}</h1>
          <p className="text-gray-700 text-lg">{product.description}</p>
          <h3 className="text-2xl font-semibold text-green-600">
            {product.price} EUR
          </h3>

          <form onSubmit={handelCart}>
            <div className="flex items-center gap-4 mt-4">
              <input
                type="number"
                value={qty}
                min="1"
                onChange={(e) => setQty(e.target.value)}
                className="w-24 p-2 border rounded-lg focus:ring-2 focus:ring-gray-400 outline-none"
              />
              <button
                type="submit"
                className="bg-gray-800 hover:bg-gray-900 text-white py-2 px-6 rounded-lg shadow-md hover:scale-105 transition"
              >
                Add to Cart
              </button>
            </div>
          </form>
        </div>

        <div className="space-y-6 sticky top-8 animate-slide-right">
          <h3 className="text-xl mt-6">Reviews</h3>

          {review.length > 0 ? (
            <div className="space-y-4 mt-4">
              {review.map((r, index) => (
                <div key={index} className="p-4 border rounded-lg shadow-sm">
                  <p className="font-medium">{r.review}</p>
                  <p className="text-black">{r.rating} ⭐</p>
                </div>
              ))}
            </div>
          ) : (
            <p className="text-2xl mt-2">0 reviews for this product</p>
          )}

          <h3 className="mt-6 font-semibold text-lg">Write a Review:</h3>
          <form onSubmit={handleReview} className="space-y-4">
            <input
              type="text"
              name="review"
              value={form.review}
              onChange={handleChange}
              placeholder="Write your review"
              required
              className="w-full border border-green-500 p-2 rounded"
            />
            <input
              type="number"
              min={1}
              max={5}
              name="rating"
              value={form.rating}
              onChange={handleChange}
              required
              className="w-20 border p-2 rounded"
            />
            <button
              type="submit"
              className="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition"
            >
              Submit Review
            </button>
          </form>
        </div>
      </div>

      <div className="mt-10 p-4 border-t">
        <h3 className="text-lg font-semibold">🛒 Cart Preview:</h3>
        {cart.length > 0 ? (
          <ul className="list-disc pl-6 mt-2">
            {cart.map((item) => (
              <li key={item.id}>
                {item.name} - Qty: {item.qty} - Price: {item.price} EUR
              </li>
            ))}
          </ul>
        ) : (
          <p className="text-gray-600">Cart is empty</p>
        )}
      </div>

      <style>
        {`
          @keyframes slide-left {
            0% { opacity: 0; transform: translateX(-50px); }
            100% { opacity: 1; transform: translateX(0); }
          }
          @keyframes slide-right {
            0% { opacity: 0; transform: translateX(50px); }
            100% { opacity: 1; transform: translateX(0); }
          }
          .animate-slide-left {
            animation: slide-left 0.7s ease-out forwards;
          }
          .animate-slide-right {
            animation: slide-right 0.7s ease-out forwards;
          }
        `}
      </style>
    </div>
  );
}

export default Product;
