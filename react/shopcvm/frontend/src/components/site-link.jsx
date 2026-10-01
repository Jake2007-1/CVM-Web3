import {NavLink} from "react-router"

export default function SiteLink({href,children}) {
    return  <NavLink className="underline hover:opacity-10 hover:text-6xl duration-100" to={href}>
                {children}
            </NavLink>
}