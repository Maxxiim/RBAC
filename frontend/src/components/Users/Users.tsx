import {useEffect, useState} from "react";
import {Link, useNavigate} from "react-router-dom";

function Users() {
    const navigate = useNavigate();

    const [authChecked, setAuthChecked] = useState(false);
    const [users, setUsers] = useState([]);

    useEffect(() => {
        const controller = new AbortController();

        async function checkAutorization() {
            try {
                const response = await fetch('http://localhost:8001/auth/check', {
                    signal: controller.signal,
                    method: 'GET',
                    credentials: "include",
                    headers: {
                        'Content-Type': 'application/json',
                    },
                });

                if (response.status === 401) {
                    navigate('/login');
                    return;
                }

                const result = await response.json();

                if (!result.authenticated) {
                    navigate('/login');
                }

                setAuthChecked(true)
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.log(error.message);
            }
        }

        checkAutorization();

        return () => controller.abort();
    }, [navigate])

    useEffect(() => {
        const controller = new AbortController();

        async function getUsers() {
            try {
                const response = await fetch('http://localhost:8001/users', {
                    signal: controller.signal,
                    method: 'GET',
                    credentials: "include",
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })


                if (response.status === 403) {
                    navigate('/profile');
                    return;
                }

                if (!response.ok) {
                    console.log('Error:', response.status);
                    return;
                }

                const res = await response.json();

                setUsers(res.data ?? []);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.log(error.message);
            }
        }

        getUsers();
        return () => controller.abort();
    }, [authChecked])


    return (
        <>
            <ul>

                {users.map((user) =>
                    <Link to={`/users/${user.id}`} key={user.id}>
                        <li>{user.name}</li>
                    </Link>
                )}
            </ul>
            <button onClick={() => navigate(
                '/profile',
                {replace: true})}
                    type="button">
                Профиль
            </button>
        </>

    )
}

export default Users;
