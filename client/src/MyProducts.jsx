import { useEffect, useState } from "react";
import axios from "axios";
import ProductList from "./ProductList";
import { Box, CircularProgress, Container, Typography } from "@mui/material";

/**
 * Fetches the products that the user has rated
 * @param {Object} user The user object
 * @returns {Array} The products that the user has rated
 */
const fetchProducts = async (user) => {
    if (!user.id) return [];
    try {
        const response = await axios.get(
            `http://localhost:8080/api/user/${user.id}/voted_products`
        );
        return response.data;
    } catch (err) {
        console.log(err);
    }
};

/**
 * The component that displays the products that the user has rated
 * @param {Object} user The user object
 * @param {Boolean} recalculated Whether the products should be recalculated
 * @returns {JSX.Element} The component
 * */
const MyProducts = ({ user, recalculated }) => {
    const [ratedProducts, setRatedProducts] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        if (recalculated){
            (async () => {
                setLoading(true);
                setRatedProducts(await fetchProducts(user));
                setLoading(false);
            })();
        }
    } , [user, recalculated]);

    useEffect(() => {
        if (!user.id) return;
        (async () => {
            setLoading(true);
            setRatedProducts(await fetchProducts(user));
            setLoading(false);
        })();
    }, [user]);
    
    if (loading)
        return (
            <Box sx={{ display: "flex", justifyContent: "center", mt: 20 }}>
                <CircularProgress />
            </Box>
        );
    // POST the change of the vote to the server and update the state
    async function handleChangeRating(productId, data) {
        if (data === 0 || productId === 0) return;
        console.log(
            `Change rating for product ${productId}: ${data} of the user ${user.id}`
        );
        try {
            const result = await axios.post(`http://localhost:8080/api/change_vote`, {
                user_id: parseInt(user.id),
                product_id: productId,
                stars: data,
            });
            console.log(result);
            setRatedProducts( await fetchProducts(user));

        } catch (err) {
            console.log(err);
        }   
    }

    // If the user has not rated any products yet, display a message
    if (!ratedProducts || ratedProducts.length === 0) {
        return (
            <>
                <Typography variant="h3" align="center" sx={{ m: 2 }}>
                    My Products
                </Typography>
                <Container sx={{ mt: 10, display: "flex", justifyContent: "center" }}>
                    <Typography variant="h4" sx={{ mt: 2, fontWeight: 'bold' }}>
                        You have not rated any products yet!
                    </Typography>
                </Container>
            </>
        )
    }
    

    return (
        <>
            <ProductList
                heading="My Products"
                productCount={6}
                products={ratedProducts}
                showPagination={true}
                handleChangeRating={handleChangeRating}
            />
        </>
    );
};

export default MyProducts;
