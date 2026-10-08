import Button from "../components/button";
import SiteLayout from "../layout/site-layout";
import logo from "./../assets/img/logo.png"

export default function Index() {
  let divId = "idDuDiv";
  let style = "darker"
  
  const handleClick = (num) => {
    console.log("ici", num);
  }

  return  <SiteLayout title="Acceuil" patate={style} color="red">
            <h1 onClick={handleClick}>Bienvenu</h1>
            <img src={logo} alt="Logo du site" />
            <img src="/favicon.svg" alt="" />
            <Button onClick={() => handleClick(1)}>Cliquz-moi!!!</Button>
            <Button className="bg-white" onClick={() => handleClick(1)}>Cliquz-moi!!!</Button>

          </SiteLayout>
}
