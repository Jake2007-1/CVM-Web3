
import SiteLink from "../components/site-link"

export default function SiteLayout({title, showMenu = true, patate, children, ...props}){
    console.log(props.color)
    return  <>
                <header>ShopCVM - {title}</header>
                <div className="flex bg-amber-600">
                    {
                        showMenu ? 
                            <nav className="w-40 " >
                                <ul>
                                    <li>
                                        <SiteLink href="contact">Contact</SiteLink>
                                    </li>
                                    <li>
                                        <SiteLink href="/">Index</SiteLink>
                                    </li>
                                    <li>
                                        <SiteLink href="/produits">produits</SiteLink>
                                    </li>
                                    <li>
                                        <SiteLink href="/produits/vetement">Vêtements</SiteLink>
                                    </li>
                                    
                                    
                                </ul>
                            </nav>
                        : 
                            null
                    }
                    
                    <main>
                        {children}
                    </main>
                </div>
                <footer>

                </footer>
            </>
}