import React from "react";
import { Link as RouterLink } from "react-router-dom";
import { Toolbar, AppBar, Box, Typography, Button } from "@mui/material";
import RefreshIcon from "@mui/icons-material/Refresh";
import axios from "axios";
import { blue } from "@mui/material/colors";

/**
 * The navbar component, on which the user can navigate to different pages
 * Admin users can also recalculate the ratings and update the settings
 * @param {Object} props The props
 * @returns {JSX.Element} The navbar component
 */
const Navbar = ({ user, setRecalculated, setMainMetric }) => {
    const recalculateHandlerSpearman = async () => {
        setRecalculated(false);
        const response = await axios.get(
            `http://localhost:8080/api/update_extrapolated_ratings/1`
        );
        setRecalculated(true);
        setMainMetric("spearman");
        console.log(response);
    };
    const recalculateHandlerCosin = async () => {
        setRecalculated(false);
        const response = await axios.get(
            `http://localhost:8080/api/update_extrapolated_ratings/2`
        );
        setRecalculated(true);
        setMainMetric("cosin");
        console.log(response);
    };
    return (
        <>
            <AppBar position="static">
                <Toolbar>
                    <Box
                        sx={{
                            display: "flex",
                            alignItems: "center",
                            width: "100%",
                        }}
                    >
                        <RouterLink to="/">
                            <Typography
                                variant="h6"
                                component="div"
                                color="white"
                                mr={10}
                            >
                                VWM Collaborative Filtering
                            </Typography>
                        </RouterLink>
                        <RouterLink to="/my-products">
                            <Typography
                                variant="h6"
                                component="div"
                                color="white"
                                mr={10}
                            >
                                My Products
                            </Typography>
                        </RouterLink>
                        <RouterLink to="/similar-users">
                            <Typography
                                variant="h6"
                                component="div"
                                color="white"
                                mr={10}
                            >
                                Similar users
                            </Typography>
                        </RouterLink>
                        {user.isAdmin && (
                            <RouterLink to="/admin-settings">
                                <Typography
                                    variant="h6"
                                    component="div"
                                    color="white"
                                >
                                    Admin settings
                                </Typography>
                            </RouterLink>
                        )}
                        {user.isAdmin && (
                            <Button
                                variant="contained"
                                sx={{
                                    color: "white",
                                    backgroundColor: blue[400],
                                    ml: 5,
                                }}
                                startIcon={<RefreshIcon />}
                                onClick={recalculateHandlerSpearman}
                            >
                                Spearman
                            </Button>
                        )}
                        {user.isAdmin && (
                            <Button
                                variant="contained"
                                sx={{
                                    color: "white",
                                    backgroundColor: blue[400],
                                    mx: 1,
                                }}
                                startIcon={<RefreshIcon />}
                                onClick={recalculateHandlerCosin}
                            >
                                Cosin
                            </Button>
                        )}
                    </Box>
                    <Box sx={{ display: "flex", alignItems: "center" }}>
                        <RouterLink to="/login">
                            <Typography
                                variant="h6"
                                component="div"
                                color="white"
                            >
                                {user.name ? `${user.name}` : "Login"}
                            </Typography>
                        </RouterLink>
                    </Box>
                </Toolbar>
            </AppBar>
        </>
    );
};

export default Navbar;
