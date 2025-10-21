import React from 'react'
import Login from './pages/Login'
import Register from './pages/Register'
import Nav from "./components/Nav"
import Shop from './pages/Shop'
import Cart from './pages/Cart'
import { BrowserRouter, Route, Routes } from "react-router-dom"
import Product from './pages/Product'
import Dashboard from './pages/Dashboard'


function App() {
  return (
   <BrowserRouter>
   <Nav/>
    <Routes>
    <Route path='/' element={<Shop/>}/>
    <Route path="/login" element={<Login />} />
     <Route path="/register" element={<Register />} />
     <Route path="/products/:id" element={<Product/>}/>
     <Route path='/cart' element={<Cart/>}/>
     <Route path='/dashboard' element={<Dashboard/>} />
    </Routes>
   </BrowserRouter>
  )
}

export default App