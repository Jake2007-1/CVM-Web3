import { createRoot } from 'react-dom/client'
import { BrowserRouter, Route, Routes } from "react-router";
import './css/global.css'
import Index from './pages/index'
import Contact from './pages/contact';
import Produit from './pages/produits';
import Produits2 from './pages/produits2';
import ProduitsAjouter from './pages/produits-ajouter';
createRoot(document.getElementById('root')).render(
    <BrowserRouter>
        <Routes>
            <Route path="/" element={<Index />} />
            <Route path="/contact" element={<Contact />} />
            <Route path="/produits" element={<Produit />} />
            <Route path="/produits/vetement" element={<Produits2 />} />
            <Route path="/produits/vetement/ajouter" element={<ProduitsAjouter />} />

        </Routes>
    </BrowserRouter>
)
