import Profile from "./src/components/Profile/Profile";
import {Routes, Route} from "react-router-dom";
import Login from "./src/components/Login/Login";
import Registration from "./src/components/Registration/Registration";
import {useState} from "react";
import Users from "./src/components/Users/Users";
import User from "./src/components/User/User";

export default function App() {

    const [csrfToken, setCsrfToken] = useState(null);

    return (
        <Routes>
            <Route path="/login"
                   element={<Login setCsrfToken={setCsrfToken}/>}
            />
            <Route path="/profile"
                   element={<Profile csrfToken={csrfToken} setCsrfToken={setCsrfToken}/>}
            />
            <Route path="/registration" element={<Registration/>}/>

            <Route path="/users" element={<Users/>}/>

            <Route path="/users/:id" element={<User/>}/>

        </Routes>
    )
}
