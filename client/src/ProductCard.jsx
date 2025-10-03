import { useState } from "react";
import Card from "@mui/material/Card";
import CardContent from "@mui/material/CardContent";
import Typography from "@mui/material/Typography";
import { Rating, CardActions, Box } from "@mui/material";

/**
 * The component that displays a product card, and allows the user to rate it, or change the rating
 * @param {Object} product The product object
 * @param {Function} handleAddNewRating The function that adds a new rating
 * @param {Function} handleChangeRating The function that changes a rating
 * @returns {JSX.Element} The component
*/
function ProductCard({ product, handleAddNewRating, handleChangeRating }) {
    const [value, setValue] = useState(product.stars || 0); // 0 is the default value for now, because not rated cards had the rating undefined

    const handleChange = (event, newValue) => {
        if (product.stars) {
            handleChangeRating(product.id, newValue);
        } else {
            handleAddNewRating(product.id, newValue);
        }
        setValue(newValue);
    };
    return (
        <Card sx={{ maxWidth: 345 }}>
            <CardContent>
                <Typography gutterBottom variant="h5" component="div">
                    {product.name}
                </Typography>
                <Typography variant="body2" color="text.secondary">
                    {product.description}
                </Typography>
            </CardContent>

            <CardActions
                sx={{ display: "flex", justifyContent: "space-between" }}
            >
                <Box>
                    <Rating
                        name="half-rating"
                        value={value}
                        onChange={handleChange}
                        precision={0.1}
                    />
                </Box>
                <Box>{
                    product?.extrapolated_rating_spearman?.toFixed(2) && <Typography variant="body2" color="text.secondary">
                       SPEARMAN {product?.extrapolated_rating_spearman?.toFixed(2)}
                    </Typography>
                }</Box>
                <Box>{
                    product?.extrapolated_rating_spearman?.toFixed(2) && <Typography variant="body2" color="text.secondary">
                       COSIN {product?.extrapolated_rating_cosin?.toFixed(2)}
                    </Typography>
                }</Box>
            </CardActions>
        </Card>
    );
}

export default ProductCard;
