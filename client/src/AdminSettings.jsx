import React, { useState } from "react";
import {
    Container,
    Paper,
    TextField,
    Button,
    Box,
    Typography,
} from "@mui/material";
import axios from "axios";

/**
 * The component that displays the admin settings, and allows the admin to change them
 * @param {Object} props The props
 * @returns {JSX.Element} The component
 */
function AdminSettings( props ) {
    const [spearmanThreshold, setSpearmanThreshold] = useState("");
    const [cosinThreshold, setCosinThreshold] = useState("");
    const [kappa, setKappa] = useState("");
    const [cpa, setCPA] = useState("");
    
    // POST the change to the server bout the new settings and update the state
    const handleAddSettings = async (event) => {
        event.preventDefault();
        console.log(
            `Added new settings for spearmanThreshold ${spearmanThreshold}, cosinThreshold ${cosinThreshold}, kappa ${kappa}`
        );
        try {
            const result = await axios.post(
                `http://localhost:8080/api/set_settings`,
                {
                    spearman_treshold: parseFloat(spearmanThreshold),
                    cosin_treshold: parseFloat(cosinThreshold),
                    kappa: parseFloat(kappa),
                    common_products_amount: parseFloat(cpa),
                }
            );
            console.log(result);
        } catch (err) {
            console.log(err);
        }
    };

    return (
        <Container maxWidth="sm" sx={{ mt: 4 }}>
            <Paper sx={{ p: 2, mb: 2, display: 'flex', justifyContent: 'center' }}>
                <Typography sx={{ mr: 2 }} >
                    Cosine Threshold: {props.settings.cosin_treshold}
                </Typography>
                <Typography sx={{ mr: 2 }}>
                    Spearman Threshold: {props.settings.spearman_treshold}
                </Typography>
                <Typography sx={{ mr: 2 }}>
                    Kappa: {props.settings.kappa}
                </Typography>
                <Typography>
                    CPA: {props.settings.common_products_amount}
                </Typography>
            </Paper>
            <Paper sx={{ p: 2 }}>
                <Typography variant="h4" sx={{ mb: 2 }}>
                    Admin Settings
                </Typography>
                <Box component="form" onSubmit={handleAddSettings}>
                    <TextField
                        label="Spearman Threshold"
                        variant="outlined"
                        fullWidth
                        type="text"
                        value={spearmanThreshold}
                        onChange={(event) =>
                            setSpearmanThreshold(event.target.value)
                        }
                        sx={{ mb: 2 }}
                    />
                    <TextField
                        label="Cosin Threshold"
                        variant="outlined"
                        fullWidth
                        type="text"
                        value={cosinThreshold}
                        onChange={(event) =>
                            setCosinThreshold(event.target.value)
                        }
                        sx={{ mb: 2 }}
                    />
                    <TextField
                        label="Kappa"
                        variant="outlined"
                        fullWidth
                        type="text"
                        value={kappa}
                        onChange={(event) => setKappa(event.target.value)}
                        sx={{ mb: 2 }}
                    />
                    <TextField
                        label="Common Products Amount"
                        variant="outlined"
                        fullWidth
                        type="text"
                        value={cpa}
                        onChange={(event) => setCPA(event.target.value)}
                        sx={{ mb: 2 }}
                    />
                    <Button type="submit" variant="contained">
                        Submit
                    </Button>
                </Box>
            </Paper>
        </Container>
    );
}

export default AdminSettings;
