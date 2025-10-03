import React, { useEffect, useState } from "react";
import axios from "axios";
import {
    Table,
    TableBody,
    TableCell,
    TableContainer,
    TableHead,
    TableRow,
    TableSortLabel,
} from "@mui/material";

/**
 * Fetches the similar users from the server
 * @param {Object} user The user object
 * @returns {Array} The similar users
 */ 
const getSimilarUsers = async (user) => {
    const response = await axios.get(
        `http://localhost:8080/api/user/${user.id}/similar_users`
    );
    return response.data;
};

/**
 * The table of the information about the similarities between the users with the given user
 * @param {Object} user The user object
 * @param {Boolean} recalculated Whether the similar users should be recalculated
 * @returns {JSX.Element} The component
 */
const SimilarUsers = ({ user, recalculated }) => {
    const [similarUsers, setSimilarUsers] = useState([]);
    const [sortConfig, setSortConfig] = useState({
        key: "username",
        direction: "asc",
    });

    useEffect(() => {
        const fetchData = async () => {
            const data = await getSimilarUsers(user);
            setSimilarUsers(data);
        };
        fetchData();
    }, [user, recalculated]);

    // Sort the table by the given key, ascending or descending depending on the current sortConfig
    const handleSort = (key) => {
        let direction = "asc";
        if (sortConfig.key === key && sortConfig.direction === "asc") {
            direction = "desc";
        }
        setSortConfig({ key, direction });
        const sortedData = [...similarUsers].sort((a, b) => {
            if (a[key] < b[key]) {
                return direction === "asc" ? -1 : 1;
            }
            if (a[key] > b[key]) {
                return direction === "asc" ? 1 : -1;
            }
            return 0;
        });
        setSimilarUsers(sortedData);
    };

    return (
        <TableContainer>
            <Table>
                <TableHead>
                    <TableRow>
                        <TableCell>
                            <TableSortLabel
                                active={sortConfig.key === "second_user_name"}
                                direction={sortConfig.direction}
                                onClick={() => handleSort("second_user_name")}
                            >
                                Username
                            </TableSortLabel>
                        </TableCell>
                        <TableCell>
                            <TableSortLabel
                                active={
                                    sortConfig.key === "coeficient_spearman"
                                }
                                direction={sortConfig.direction}
                                onClick={() =>
                                    handleSort("coeficient_spearman")
                                }
                            >
                                Coeficient spearman
                            </TableSortLabel>
                        </TableCell>
                        <TableCell>
                            <TableSortLabel
                                active={sortConfig.key === "coeficient_cosin"}
                                direction={sortConfig.direction}
                                onClick={() => handleSort("coeficient_cosin")}
                            >
                                Coeficient cosin
                            </TableSortLabel>
                        </TableCell>
                        <TableCell>
                            <TableSortLabel
                                active={
                                    sortConfig.key ===
                                    "second_user_average_vote"
                                }
                                direction={sortConfig.direction}
                                onClick={() =>
                                    handleSort("second_user_average_vote")
                                }
                            >
                                Average vote
                            </TableSortLabel>
                        </TableCell>
                    </TableRow>
                </TableHead>
                <TableBody>
                    {similarUsers.map((user) => (
                        <TableRow key={user.second_user_id}>
                            <TableCell>{user.second_user_name}</TableCell>
                            <TableCell>
                                {
                                    user.coeficient_spearman ? user.coeficient_spearman.toFixed(8) : "No similarity"
                                }
                            </TableCell>
                            <TableCell>
                                {
                                    user.coeficient_cosin ? user.coeficient_cosin.toFixed(8) : "No similarity"
                                }
                            </TableCell>
                            <TableCell>
                                {
                                    user.second_user_average_vote ? user.second_user_average_vote.toFixed(8) : "No votes"
                                }
                            </TableCell>
                        </TableRow>
                    ))}
                </TableBody>
            </Table>
        </TableContainer>
    );
};

export default SimilarUsers;
