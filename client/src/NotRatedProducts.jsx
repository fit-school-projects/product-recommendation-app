import React, { useEffect, useState } from "react";
import {
    Container,
    Paper,
    CircularProgress,
    Box,
    Radio,
    FormControlLabel,
    RadioGroup,
    Typography,
} from "@mui/material";
import ProductList from "./ProductList";
import axios from "axios";

/**
 * Fetches the products that the user has not rated yet
 * @param {Object} user The user object
 * @returns {Array} The products that the user has not rated yet
 */
const fetchProducts = async (user) => {
    if (!user.id) return [];
    try {
        const response = await axios.get(
            `http://localhost:8080/api/user/${user.id}/relevant_products`
        );
        return response.data;
    } catch (err) {
        console.log(err);
    }
};

/**
 * Sorts the products by the given metric
 * @param {Array} products The products to sort
 * @param {String} metric The metric to sort by
 * @returns {Array} The sorted products
 */
function sortProducts(products, metric) {
    const sortedProducts = [...products]; // Create a copy of the products array
    if (metric === "spearman") {
      sortedProducts.sort(
        (a, b) =>
          b.extrapolated_rating_spearman - a.extrapolated_rating_spearman
      );
    } else {
      sortedProducts.sort(
        (a, b) => b.extrapolated_rating_cosin - a.extrapolated_rating_cosin
      );
    }
    return sortedProducts;
  }
  

/**
 * Fetches the settings from the server
 * @returns {Object} The updated settings
 */

const fetchSettings = async () => {
    try {
        const response = await axios.get(
            `http://localhost:8080/api/get_settings`
        );
        console.log(response.data);
        return response.data;
    } catch (err) {
        console.log(err);
    }
};

/**
 * The component that displays the products that the user has not rated yet
 * @param {Object} user The user object
 * @param {Boolean} recalculated Whether the products have been recalculated
 * @param {String} mainMetric The main metric to sort by
 * @param {Function} setSettings The function to set the settings
 * @param {Object} settings The settings object
 * @returns {JSX.Element} The component
 * 
*/
const NotRatedProducts = ({ user, recalculated, mainMetric, setSettings, settings }) => {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(false);
    const [metric, setMetric] = useState("spearman");
    const [sortedProducts, setSortedProducts] = useState([]);

    useEffect(() => {
        if (recalculated) {
            (async () => {
                setLoading(true);
                const fetchedProducts = await fetchProducts(user);
                setMetric(mainMetric);
                setProducts(await sortProducts(fetchedProducts, mainMetric));
                setLoading(false);
            })();
        }
    }, [user, recalculated, mainMetric]);

    useEffect(() => {
        if (!user.id) return;
        (async () => {
            setLoading(true);
            const fetchedProducts = await fetchProducts(user);
            setProducts(sortProducts(fetchedProducts, "spearman"));
            setSettings(await fetchSettings());
            setLoading(false);
        })(); 
    }, [user, setSettings]);

    useEffect(() => {
        if (products.length > 0) {
            setSortedProducts(sortProducts(products, metric));
        }
    }, [products, metric]);

    if (loading)
        return (
            <Box sx={{ display: "flex", justifyContent: "center", mt: 20 }}>
                <CircularProgress />
            </Box>
        );

    if ( !user.id  ) {
        return (
            <>
                <Typography variant="h3" align="center" sx={{ m: 10 }}>
                    WELCOME!
                </Typography>
                <Container sx={{ mt: 10, display: "flex", justifyContent: "center" }}>
                    <Typography variant="h4" sx={{ mt: 2, fontWeight: 'bold' }}>
                        Please log in to see your recommendations!
                    </Typography>
                </Container>
            </>
        )
    }

    if ( user.id && !sortedProducts.length ) {
        return (
            <>
                <Typography variant="h3" align="center" sx={{ m: 2 }}>
                    Not Rated Products
                </Typography>
                <Container sx={{ mt: 10, display: "flex", justifyContent: "center" }}>
                    <Typography variant="h4" sx={{ mt: 2, fontWeight: 'bold' }}>
                        SOLD OUT!
                    </Typography>
                </Container>
            </>
        )
    }

    
    // POST the change about new reting to the server
    async function handleAddNewRating(productId, data) {
        if (data === 0 || productId === 0) return;
        console.log(
            `Added new rating for product ${productId}: ${data} of the user ${user.id}`
        );
        try {
            const result = await axios.post(
                `http://localhost:8080/api/add_vote`,
                {
                    user_id: parseInt(user.id),
                    product_id: productId,
                    stars: data,
                }
            );
            console.log(result);
            const fetchedProducts = await fetchProducts(user);
            setProducts(fetchedProducts);
        } catch (err) {
            console.log(err);
        }
    }

    // set the metric to sort by
    function handleMetricChange(event) {
        setMetric(event.target.value);
    }
    
    return (
        <Container sx={{ mt: 2 }}>
            <Paper sx={{ p: 2, mb: 2 }}>
                <Box sx={{ display: "flex", alignItems: "center" }}>
                    <RadioGroup
                        row
                        aria-label="metric"
                        value={metric}
                        onChange={handleMetricChange}
                        sx={{ mr: 2 }}
                    >
                        <FormControlLabel
                            value="cosin"
                            control={<Radio />}
                            label="Cosin"
                            sx={{ mr: 2 }}
                        />
                        <FormControlLabel
                            value="spearman"
                            control={<Radio />}
                            label="Spearman"
                        />
                    </RadioGroup>
                        <Typography sx={{ ml: 10, mr: 2 }} >
                            Cosine Threshold: {settings.cosin_treshold}
                        </Typography>
                        <Typography sx={{ mr: 2 }}>
                            Spearman Threshold: {settings.spearman_treshold}
                        </Typography>
                        <Typography sx={{ mr: 2 }}>
                            Kappa: {settings.kappa}
                        </Typography>
                        <Typography>
                            CPA: {settings.common_products_amount}
                        </Typography>
                </Box>
            </Paper>
            <Paper sx={{ my: 1, p: 2 }}>
                <ProductList
                    heading="Recommended Products"
                    productCount={6}
                    products={sortedProducts}
                    showPagination={false}
                    handleAddNewRating={handleAddNewRating}
                />
            </Paper>
            <Paper sx={{ my: 1, p: 2 }} elevation={0}>
                <ProductList
                    heading="Not Rated Products"
                    productCount={6}
                    products={sortedProducts.slice(6)}
                    showPagination={true}
                    handleAddNewRating={handleAddNewRating}
                />
            </Paper>
        </Container>
    );
};

export default NotRatedProducts;
