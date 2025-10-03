import React, { useState } from "react";
import { Button, Container, Grid, TextField } from "@mui/material";
import { styled } from "@mui/material/styles";
import axios from "axios";

/**
 * The login page, where the user can login with their unique username 
 * The username is validated against the users in the database and if it exists
 * the user is redirected to the home page and username is stored in local storage
 * @param {Object} props The props
 * @returns {JSX.Element} The login page
 */
function LoginPage(props) {
    const LoginContainer = styled(Container)({
        display: "flex",
        justifyContent: "center",
        padding: "2rem",
    });

    const [submitDisabled, setSubmitDisabled] = useState(false);

    const handleSubmit = async (e) => {
        setSubmitDisabled(true); // disable the submit button
        e.preventDefault();
        const responseUsers = await axios.get(
            `http://localhost:8080/api/users`
        );
        const users = responseUsers.data;
        const findUser = users.find((user) => user.name === e.target[0].value);
        console.log(findUser);
            if (findUser) {
            console.log(findUser.id);
            props.setUser(findUser);
            localStorage.setItem("user", JSON.stringify(findUser));
            window.location.href = "/";
        } else {
            alert("User not found");
        }
        setSubmitDisabled(false); // enable the submit button
    };

    return (
        <>
            <LoginContainer>
                <form onSubmit={handleSubmit}>
                    <TextField
                        label="username"
                        placeholder="enter username"
                        variant="outlined"
                        required
                    />
                    <Grid mt={1}>
                        <Button
                            variant="contained"
                            color="primary"
                            type="submit"
                            disabled={submitDisabled}
                        >
                            Login
                        </Button>
                    </Grid>
                </form>
            </LoginContainer>
        </>
    );
}

export default LoginPage;
