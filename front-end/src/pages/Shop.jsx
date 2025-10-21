import { Link } from "react-router-dom";
import api from "../api";
import React, { useEffect, useState } from "react";

function Shop() {
  const [products, setProducts] = useState([]);
  const[query,setQuery]=useState("");

  useEffect(() => {
    api
      .get("/products")
      .then((response) => {
        console.log(response.data);
        setProducts(response.data);
      })
      .catch((error) => {
        console.error("API error:", error);
      });
  }, []);


  const handelSearch=(e)=>{
    const value=e.target.value;

    setQuery(value);

    if(value.trim() ==="")
    {
      api.get('/products')
      .then((res)=>setProducts(res.data));
    }
    else{
      api.post('/search',{query:value})
      .then((res)=>setProducts(res.data));
    }
  }
  return (
    <>
    <form action="" className="w-full  mx-auto p-5">
  <input 
    type="search" 
    name="search" 
    value={query}
    onChange={handelSearch}
    placeholder="Search..." 
    class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
  />
</form>

      {products.length > 0 ? (
        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 container mx-auto py-10">
          {products.map((product) => (
            <div
              key={product.id}
              className="relative group rounded-2xl overflow-hidden shadow-2xl transform hover:scale-[1.02] transition duration-500"
            >
              <img
                src={`http://127.0.0.1:8000/fotot/${product.image}`}
                alt={product.name}
                className="w-full h-96 object-cover group-hover:scale-110 transition-transform duration-700"
              />

              <div className="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent opacity-90 group-hover:opacity-100 transition duration-500"></div>

              <div className="absolute bottom-0 left-0 right-0 p-6 text-white">
                <h1 className="text-3xl font-extrabold mb-2 drop-shadow-lg group-hover:text-yellow-400 transition">
                  {product.name}
                </h1>
                <p className="text-sm text-gray-200 mb-3 line-clamp-2">
                  {product.description}
                </p>

                <div className="flex items-center justify-between">
                  <span className="text-2xl font-bold text-yellow-400 drop-shadow">
                    ${product.price}
                  </span>
                  <Link 
                  to={`/products/${product.id}`}
                    className="px-5 py-2 rounded-full bg-yellow-400 hover:bg-yellow-500 text-sm font-bold uppercase tracking-wide text-gray-900 shadow-lg transition transform hover:scale-105 active:scale-95">
                   See details
                  </Link>
                </div>
              </div>

              <div className="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700 ease-in-out"></div>
            </div>
          ))}
        </div>
      ) : (
        <p className="text-center text-gray-500 text-lg py-20">
          Nuk ekziston asnje produkt
        </p>
      )}
    </>
  );
}

export default Shop;
