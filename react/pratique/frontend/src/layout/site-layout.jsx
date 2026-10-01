import { NavLink } from "react-router"

export default function SiteLayout({title, patate, children, ...props}){
    console.log(props.color)
    return  <>
                <header>Pratique - {title}</header>
                <div>
                    <nav>
                        <ul>
                            <li>
                                <NavLink to="/contact">Contact</NavLink>
                            </li>
                            <li>
                                <NavLink to="/">Index</NavLink>
                            </li>
                            <li>
                                <NavLink to="/produits">produits</NavLink>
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