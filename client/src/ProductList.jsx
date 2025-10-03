import { Typography, Grid, Pagination, Container } from "@mui/material";
import React, { useState } from "react";
import ProductCard from "./ProductCard";

/**
 * The component that displays a list of products, with pagination, and a heading
 * @param {Object} props The props
 * @returns {JSX.Element} The component
 */
export default function ProductList({
    heading,
    productCount,
    products,
    showPagination,
	handleChangeRating,
	handleAddNewRating
}) {
    const [page, setPage] = useState(1);
    if (!products || products.length === 0) return null;
    const handleChangePage = (event, val) => {
        setPage(val);
    };
    return (
        <>
            <Container
                sx={{
                    display: "flex",
                    flexDirection: "column",
                    justifyContent: "center",
                    alignItems: "center",
                }}
            >
                <Typography variant="h3" align="center" sx={{ m: 2 }}>
                    {heading}
                </Typography>
                <Grid
                    container
                    spacing={2}
                    sx={{ width: "100%" }}
                    justifyContent="center"
                >
                    {products
                        .slice((page - 1) * productCount, page * productCount)
                        .map((product) => (
                            <Grid key={product.id} item xs={12} sm={6} md={4}>
                                <ProductCard product={product} handleAddNewRating={handleAddNewRating} handleChangeRating={handleChangeRating} />
                            </Grid>
                        ))}
                </Grid>
                {showPagination && productCount < products.length && (
                    <Pagination
                        count={Math.ceil(products.length / productCount)}
                        page={page}
                        onChange={handleChangePage}
                        variant="outlined"
                        shape="rounded"
                        sx={{ mt: 4 }}
                    />
                )}
            </Container>
        </>
    );
}
