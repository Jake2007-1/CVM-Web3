import MovingSquare from "../components/moving-square";
import SiteLayout from "../layout/site-layout";

export default function Contact() {
  let divId = "idDuDiv";
  let style = "darker"
  
  const handleClick = () => {
    console.log("ici");
  }

  return  <SiteLayout title="Contact">
            <h1 onClick={handleClick}>Contact</h1>
            <MovingSquare></MovingSquare>
          </SiteLayout>
}
