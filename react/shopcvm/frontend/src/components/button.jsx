export default function Button({className = "",disabled,onClick, children}){
    
    return  <button disabled={disabled} onClick={onClick} className={"border border-amber-600 p-1 px-2 hover:outline cursor-pointer " + (disabled ? " opacity-45" : "") + className}>
                {children}
            </button>
}