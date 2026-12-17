import {useEffect, useState} from 'react';
import {replace, useNavigate} from 'react-router-dom';

function Profile({csrfToken, setCsrfToken}) {
    const navigate = useNavigate();
    const [user, setUser] = useState(null);
    const [error, setError] = useState(null);
    const [loading, setLoading] = useState(true);


    useEffect(() => {
        async function getProfile() {
            try {
                const response = await fetch(`http://localhost:8001/profile`, {
                    method: 'GET',
                    credentials: 'include'
                });

                if (response.status === 401) {
                    // navigate('/', {replace: true});
                    // return;
                }
                
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Ошибка получения профиля');
                }

                setUser(result.data);
                setCsrfToken(result.csrf_token);

            } catch (error) {
                setError(error.message);
            } finally {
                setLoading(false);
            }
        }

        getProfile();
    }, [navigate]);

    async function logOut() {
        try {
            const response = await fetch('http://localhost:8001/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-Token': csrfToken,
                },
                credentials: 'include'
            });

            if (response.status === 401) {
                navigate('/', {replace: true});
                return;
            }
            
            const result = await response.json();
            console.log(result, 'log');

            if (!response.ok) {
                throw new Error(result.error || 'Ошибка выхода');
            }

            navigate('/login', {replace: true});

        } catch (error) {
            setError(error.message);
        }
    }

    if (loading) {
        return <div>Загрузка профиля...</div>;
    }

    if (error) {
        return <div>Ошибка: {error}</div>;
    }

    if (!user) {
        return null;
    }

    return (
        <div>
            <h1>Профиль пользователя</h1>
            <p>ID: {user.id}</p>
            <p>Имя: {user.name}</p>
            <p>Email: {user.email}</p>
            <p>role: {user.role}</p>
            <button onClick={logOut} type="button">
                Выход
            </button>
            <button onClick={() => navigate(
                '/users',
                {replace: true})}
                    type="button">
                Пользователи
            </button>

        </div>
    );
}

export default Profile;
