import { useState } from "react";
import SiteLayout from "../layout/site-layout";
import Button from "../components/button";

export default function ProduitsAjouter() {
    const [showSuccessMessage, setShowSuccessMessage] = useState(false);
    const [data, setData] = useState({
        qty : 1,
        name : ""
    });

    const handleSubmit = evt =>{
        evt.preventDefault();
        
        // Appeler un API pour ajouter notre vêtement

        let formData = new FormData();
        formData.append("quantite", data.qty);
        formData.append("nom", data.name);

        fetch("/api/products-add.php" , {
            method: "POST",
            body: formData,
        })
        .then(reponse => reponse.json())
        .then(result => {
            if (result == "Ok"){
                setShowSuccessMessage(true)
                setData({
                qty : 1,
                name : ""
                })
            }
            else
                setShowSuccessMessage(false)
        })
        
    }

    return    <SiteLayout showMenu={false} title="Vêteemnts - Nouveau">
                    <h1 >Ajouter un nouveau vêtement a vendre</h1>
                    {
                        showSuccessMessage ?
                        <div className="bg-green-50 text-green-600 p-1 border my-2">
                            Merci, produit ajouter!
                        </div>
                        :
                        null
                    }
                    
                    <form onSubmit={handleSubmit} className="bg-white border p-1 roudned" >
                        <div>
                            Quantité : 
                                <input
                                    type="number"
                                    min="1"
                                    step="1"
                                    name="quantity" 
                                    className="border" 
                                    value={data.qty}
                                    required={true}
                                    onChange={evt => {setData({...data, qty : evt.target.value})}}/>
                        </div>
                        <div className="mt-1">
                            Nom : <input type="text" name="name" className="border" value={data.name} required={true} onChange={evt => {setData({...data, name : evt.target.value})}} />
                        </div>
                        <div>

                            <Button>Ajouter</Button>

                            
                        </div>
                    </form>
                </SiteLayout>
}
