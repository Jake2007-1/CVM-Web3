import { useEffect, useState } from "react";
import SiteLayout from "../layout/site-layout";
import { data, NavLink } from "react-router";

export default function Produits2() {
   
    const [vetements, setVetememts] = useState([]);

    useEffect(() => {
        let newVetements = [...vetements]; // Refaire un tableau à partir de l'ancien
        // Appeler le serveur pour obtenir ce qu'il y a  à vendre (API)
        setVetememts("Chargements en cours ... veuillez patienter")

        fetch("/api/products.php")
        .then( reponse => reponse.json()) //JSON.parse(...)
        .then(data => {
            console.log(data);
            setVetememts(data);
        })
        
        
        setVetememts(newVetements)
    }, [])

  return  <SiteLayout title="Vêtements à vendre">
            <h1>Nos vêtements en solde</h1>
            {
                vetements.map(item => {
                    return  <div key={item}>
                               - {item}
                            </div>
                })
                
            }
        
                <div className="mt-3">
                    <NavLink className="hover:underline" to="/produits/vetement/ajouter">Ajouter un prdouit</NavLink>
                </div>
            </SiteLayout>
}
