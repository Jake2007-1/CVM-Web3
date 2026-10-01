import { useState } from "react";
import Button from "../components/button";
import SiteLayout from "../layout/site-layout";
import { useRef } from "react";
import { useEffect } from "react";

export default function Produit() {
  const [products, setProducts] = useState([
  
    {id:1, name: "Zelda"},
    {id:2, name: "Witcher"},
    {id:3,name: "PoE"}
  ]
  );
  const [currentProduct, setCurrentProduct] = useState();
  let counterBuy = useRef(0);

  // Si le deuxième param es [], alors le code est exécuté au chargement de la copossante, dans le return, c'est au "onunload"
  useEffect( () => {
    console.log("composante chargée");

    return () => {
      console.log("composante retiré")
    }
  }, []);
  useEffect( () => {
    console.log("products a changé!!!")
  }, [products]);


  
  const handleConfirmBuy = () => {
    setCurrentProduct(null);
  }
  const handleCancelBuy = () => {
    let productList = [...products];
    productList.push(currentProduct);
    setProducts(productList);
    setCurrentProduct(null);
  }

  const handleBuy = (id) => {
      console.log("achat!!", id);
      let productList = products.filter(p => p.id != id);
      setCurrentProduct(products.find(p => p.id == id));
      setProducts(productList);

      counterBuy.current++;
      console.log(counterBuy.current);
  }

  return  <SiteLayout title="Produits">
            <h1>Produits</h1>
            {
              currentProduct != null ?
                <div className="border p-2 bg-gray-200">
                    Voulez-vous vraiment acheter {currentProduct.name}
                  <div className="flex justify-around gap-2">
                     <Button onClick={handleConfirmBuy}>Oui</Button>
                     <Button onClick={handleCancelBuy}>Non</Button>
                  </div>
                </div>
              :
                null
            }
            {
                products.length < 1 ?
                  <div>Désolé, aucun produit en vente</div>
                :
                products.length < 5 ?
                  <div>Nous <strong>avons {products.length} produits</strong> restants, profitez-en, achetez aujourd'hui!!</div>
                : 
                  null
            }   

            {
              products.map(product => {
                  return <div key={product.id} className="flex gap-4 items-center justify-between mb-2 bg-white p-1">
                    <div>{product.name}</div>
                    <Button disabled={currentProduct != null} onClick={() => handleBuy(product.id)}>Acheter</Button>
                    {/* {
                      currentProduct == null ?
                        <Button onClick={() => handleBuy(product.id)}>Acheter</Button>
                      :
                        null
                    } */}
                    
                  </div>
              })
            }
            
          </SiteLayout>
}
