import axios from "axios";
import { getUrl } from "@/utils/formatter";

export const getSummary = async () => {
    try {
        const response = await axios.get(`${getUrl}/project`);
        return response.data.data;
    } catch (error) {
        throw error.response?.data?.message || error.message;
    }
};

export const getOngoingProjects = async () => {
    try {
        const response = await axios.get(`${getUrl}/project/ongoing`);
        return response.data.data;
    } catch (error) {
        throw error.response?.data?.message || error.message;
    }
};

export const getProjectFilters = async () => {
  try {
    const response = await axios.get(`${getUrl}/project/filters`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getProjectLists = async (filters) => {
  try {
    const response = await axios.post(`${getUrl}/project/lists`, filters);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getProjectDetail = async (id) => {
  try {
    const response = await axios.get(`${getUrl}/project/${id}`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

