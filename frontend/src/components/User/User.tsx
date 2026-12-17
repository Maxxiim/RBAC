import {useNavigate, useParams} from "react-router-dom";
import {useEffect, useState} from "react";

function User() {
    const {id} = useParams();
    const [user, setUser] = useState([]);
    const [authChecked, setAuthChecked] = useState(false);
    const navigate = useNavigate()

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

        async function getUser(id) {
            try {
                const response = await fetch(`http://localhost:8001/users/${id}`, {
                    method: "GET",
                    credentials: "include",
                    signal: controller.signal,
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })

                if (response.status === 404) {
                    navigate('/users');
                    return;
                }

                if (response.status === 403) {
                    navigate('/profile');
                    return;
                }

                const user = await response.json()

                setUser(user.data);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.log(error.message);
            }
        }

        getUser(id);

        return () => controller.abort();
    }, [authChecked, id])

    async function delUser(id) {
        const response = await fetch(`http://localhost:8001/users/${id}`, {
            method: "DELETE",
            credentials: "include",
        });

        const res = await response.json();

        if (!response.ok) {
            console.log("Ошибка:", res.message);
            return;
        }
        console.log(res);
        navigate('/users');
    }

    const hiddenBtnDel = user.length === 0 || user.role === "admin" ? 'block' : 'block'

    return (<div>
        <button
            type={"button"}
            onClick={() => navigate(-1)}>
            prev
        </button>
        <h1>Пользователь : {id}</h1>

        <p>{`Name : ${user.name}`}</p>
        <p>{`Country : ${user.country}`}</p>
        <p>{`Email: ${user.email}`}</p>
        <p>{`Role : ${user.role}`}</p>

        <button style={{
            display: hiddenBtnDel,
            padding: '5px 10px',
            background: 'red', color: "white"
        }}
                onClick={() => delUser(user.id)}
                type={"button"}>
            del
        </button>
    </div>)
}

export default User;