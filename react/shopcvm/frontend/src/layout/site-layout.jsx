
import SiteLink from "../components/site-link"

export default function SiteLayout({title, patate, children, ...props}){
    console.log(props.color)
    return  <>
                <header>ShopCVM - {title}</header>
                <div className="flex bg-amber-600">
                    <nav className="w-40">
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
                        </ul>
                    </nav>
                    <main>
                        {children}
                    </main>
                </div>
                <footer>

                </footer>
            </>
}