import {useForm} from "react-hook-form"
import {useEffect, useState} from "react";
import {useNavigate} from "react-router-dom";

export default function Registration() {
    const navigate = useNavigate();

    const [responseServer, setResponseServer] = useState('');

    const {
        register,
        handleSubmit,
        formState: {errors},
    } = useForm();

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
                    console.log('front check 401');
                    return;
                }
                

                const result = await response.json();

                if (result.authenticated) {
                    navigate('/profile');
                }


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


    const onSubmit = async (data) => {
        try {
            const response = await fetch('http://localhost:8001/registration', {
                method: 'POST',
                credentials: "include",
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data),
            });

            const result = await response.json();
            console.log(result);

            if (!response.ok) {
                setResponseServer(result.message);
                return;
            }

            setResponseServer(result.message);

            navigate('/login');
        } catch (error) {
            console.log(error.message);
        }
    };

    return (
        <>
            <p>{responseServer}</p>
            <form onSubmit={handleSubmit(onSubmit)}>
                <div>
                    <label htmlFor="name">Имя</label>
                    <input
                        id="name"
                        type="text"
                        value={"alex"}
                        {...register("name", {
                            // required: "Введите имя",
                        })}
                    />
                    {errors.name && <p>{errors.name.message}</p>}
                </div>

                <div>
                    <label htmlFor="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        // value={'test@mail.ru'}
                        {...register("email", {
                            required: "Введите email",
                        })}
                    />
                    {errors.email && <p>{errors.email.message}</p>}
                </div>

                <div>
                    <label htmlFor="password">Пароль</label>
                    <input
                        id="password"
                        type="text"
                        value={'12345'}
                        {...register("password", {
                            // required: "Введите пароль",
                            // minLength: {
                            //     value: 3,
                            //     message: "Минимум 3 символов",
                            // },
                        })}
                    />
                    {errors.password && <p>{errors.password.message}</p>}
                </div>

                <button type="submit">Зарегистрироваться</button>
            </form>
        </>

    );
}
